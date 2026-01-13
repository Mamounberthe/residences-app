<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Contrat;
use App\Models\Recu;
use App\Models\Sejour;
use App\Models\Incident;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un client
        if (!$user || $user->role !== 'client') {
            return redirect()->route('login')
                ->with('error', 'Accès réservé aux clients.');
        }
        
        $client = \App\Models\Client::where('user_id', $user->id)->first();
        
        if (!$client) {
            return redirect()->route('client.profile.complete')
                ->with('error', 'Votre profil client est incomplet. Veuillez compléter vos informations.');
        }

        // Statistiques simples
        $stats = [
            'logements_count' => 2, // Valeur de démonstration
            'contrats_actifs' => 1, // Valeur de démonstration
            'paiements_count' => 12, // Valeur de démonstration
            'incidents_count' => 0, // Valeur de démonstration
        ];

        // Activité récente (vide pour le moment)
        $recent_activity = collect();

        return view('client.dashboard', compact('stats', 'recent_activity'));
    }

    private function getEvenementsAVenir($client)
    {
        $evenements = [];

        // Contrats qui expirent bientôt (30 jours)
        $contratsExpirants = Contrat::where('client_id', $client->id)
            ->where('status', 'signe')
            ->where('date_fin', '<=', now()->addDays(30))
            ->where('date_fin', '>', now())
            ->with(['logement.residence'])
            ->get();

        foreach ($contratsExpirants as $contrat) {
            $joursRestants = now()->diffInDays($contrat->date_fin);
            $evenements[] = [
                'type' => 'expiration_contrat',
                'titre' => 'Contrat expirant',
                'description' => "Votre contrat {{ $contrat->reference }} expire dans {$joursRestants} jours",
                'date' => $contrat->date_fin,
                'icone' => 'fas fa-calendar-alt text-warning',
                'lien' => route('client.contrats.show', $contrat),
                'urgence' => $joursRestants <= 7 ? 'high' : 'medium'
            ];
        }

        // Paiements en attente
        $paiementsEnAttente = Sejour::where('client_id', $client->id)
            ->where('status', 'actif')
            ->whereColumn('montant_verse', '<', 'montant_total')
            ->with(['logement.residence'])
            ->get();

        foreach ($paiementsEnAttente as $sejour) {
            $montantRestant = $sejour->montant_total - $sejour->montant_verse;
            $evenements[] = [
                'type' => 'paiement_attente',
                'titre' => 'Paiement en attente',
                'description' => "Solde de {$montantRestant} FCFA pour le séjour à {$sejour->logement->reference}",
                'date' => null,
                'icone' => 'fas fa-money-bill-wave text-info',
                'lien' => route('client.paiements.create'),
                'urgence' => 'medium'
            ];
        }

        // Trier par urgence et date
        usort($evenements, function($a, $b) {
            if ($a['urgence'] === 'high' && $b['urgence'] !== 'high') return -1;
            if ($a['urgence'] !== 'high' && $b['urgence'] === 'high') return 1;
            if ($a['date'] && $b['date']) {
                return $a['date'] <=> $b['date'];
            }
            return 0;
        });

        return array_slice($evenements, 0, 5);
    }

    private function getGraphiquePaiements($client)
    {
        $donnees = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $mois = now()->subMonths($i);
            $total = Recu::where('client_id', $client->id)
                ->where('status', 'valide')
                ->whereYear('date_paiement', $mois->year)
                ->whereMonth('date_paiement', $mois->month)
                ->sum('montant');
            
            $donnees[] = [
                'mois' => $mois->format('M Y'),
                'montant' => $total
            ];
        }

        return $donnees;
    }

    // API pour les statistiques du dashboard
    public function getStats()
    {
        $client = Auth::user()->client;
        
        if (!$client) {
            return response()->json(['error' => 'Aucun profil client associé'], 403);
        }

        $stats = [
            'contrats_actifs' => Contrat::where('client_id', $client->id)
                ->where('status', 'signe')
                ->where('date_fin', '>=', now())
                ->count(),
            'contrats_total' => Contrat::where('client_id', $client->id)->count(),
            'recus_valides' => Recu::where('client_id', $client->id)
                ->where('status', 'valide')
                ->count(),
            'incidents_ouverts' => Incident::whereHas('sejour', function($query) use ($client) {
                    $query->where('client_id', $client->id);
                })->whereIn('status', ['ouvert', 'en_cours'])->count(),
            'total_depense_mois' => Recu::where('client_id', $client->id)
                ->where('status', 'valide')
                ->where('date_paiement', '>=', now()->startOfMonth())
                ->sum('montant'),
            'sejours_actifs' => Sejour::where('client_id', $client->id)
                ->where('status', 'actif')
                ->count(),
        ];

        return response()->json($stats);
    }

    // API pour les notifications client
    public function getNotifications()
    {
        $client = Auth::user()->client;
        
        if (!$client) {
            return response()->json(['error' => 'Aucun profil client associé'], 403);
        }

        $notifications = [];

        // Contrats expirants
        $contratsExpirants = Contrat::where('client_id', $client->id)
            ->where('status', 'signe')
            ->where('date_fin', '<=', now()->addDays(30))
            ->where('date_fin', '>', now())
            ->count();

        if ($contratsExpirants > 0) {
            $notifications[] = [
                'type' => 'warning',
                'message' => "Vous avez {$contratsExpirants} contrat(s) qui expirent bientôt",
                'lien' => route('client.contrats.index')
            ];
        }

        // Paiements en attente
        $paiementsEnAttente = Sejour::where('client_id', $client->id)
            ->where('status', 'actif')
            ->whereColumn('montant_verse', '<', 'montant_total')
            ->count();

        if ($paiementsEnAttente > 0) {
            $notifications[] = [
                'type' => 'info',
                'message' => "Vous avez {$paiementsEnAttente} paiement(s) en attente",
                'lien' => route('client.paiements.index')
            ];
        }

        // Incidents ouverts
        $incidentsOuverts = Incident::whereHas('sejour', function($query) use ($client) {
                $query->where('client_id', $client->id);
            })->whereIn('status', ['ouvert', 'en_cours'])->count();

        if ($incidentsOuverts > 0) {
            $notifications[] = [
                'type' => 'danger',
                'message' => "Vous avez {$incidentsOuverts} incident(s) en cours",
                'lien' => route('client.incidents.index')
            ];
        }

        return response()->json($notifications);
    }

    // API pour les activités récentes
    public function getRecentActivity()
    {
        $client = Auth::user()->client;
        
        if (!$client) {
            return response()->json(['error' => 'Aucun profil client associé'], 403);
        }

        $activities = [];

        // Contrats récents
        $contratsRecents = Contrat::where('client_id', $client->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get(['id', 'reference', 'status', 'created_at']);

        foreach ($contratsRecents as $contrat) {
            $activities[] = [
                'type' => 'contrat',
                'titre' => 'Contrat ' . $contrat->reference,
                'description' => 'Statut: ' . $contrat->status,
                'date' => $contrat->created_at->format('d/m/Y H:i'),
                'icone' => 'fas fa-file-contract',
                'lien' => route('client.contrats.show', $contrat)
            ];
        }

        // Reçus récents
        $recusRecents = Recu::where('client_id', $client->id)
            ->orderBy('date_paiement', 'desc')
            ->take(3)
            ->get(['id', 'reference', 'montant', 'date_paiement']);

        foreach ($recusRecents as $recu) {
            $activities[] = [
                'type' => 'recu',
                'titre' => 'Reçu ' . $recu->reference,
                'description' => 'Montant: ' . number_format($recu->montant, 0, ',', ' ') . ' FCFA',
                'date' => $recu->date_paiement->format('d/m/Y H:i'),
                'icone' => 'fas fa-receipt',
                'lien' => route('client.recus.show', $recu)
            ];
        }

        // Trier par date
        usort($activities, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });

        return response()->json(array_slice($activities, 0, 5));
    }
}
