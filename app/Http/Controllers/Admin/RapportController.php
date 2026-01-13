<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Contrat;
use App\Models\Sejour;
use App\Models\Paiement;
use App\Models\Logement;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RapportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Statistiques générales
        $stats = [
            'total_clients' => Client::count(),
            'total_contrats' => Contrat::count(),
            'total_sejours' => Sejour::count(),
            'total_paiements' => Paiement::count(),
            'total_reservations' => Reservation::count(),
            'total_logements' => Logement::count(),
        ];

        // Activité récente
        $recentActivity = [
            'new_clients_today' => Client::whereDate('created_at', today())->count(),
            'new_contrats_today' => Contrat::whereDate('created_at', today())->count(),
            'new_sejours_today' => Sejour::whereDate('created_at', today())->count(),
            'payments_today' => Paiement::whereDate('created_at', today())->count(),
        ];

        // Tendances mensuelles
        $monthlyTrends = [
            'clients_last_6_months' => Client::where('created_at', '>=', now()->subMonths(6))
                ->selectRaw('to_char(created_at, \'YYYY-MM\') as month, COUNT(*) as count')
                ->groupBy('month')
                ->orderBy('month')
                ->get(),
            'contrats_last_6_months' => Contrat::where('created_at', '>=', now()->subMonths(6))
                ->selectRaw('to_char(created_at, \'YYYY-MM\') as month, COUNT(*) as count')
                ->groupBy('month')
                ->orderBy('month')
                ->get(),
        ];

        return view('admin.rapports.index', compact('stats', 'recentActivity', 'monthlyTrends'));
    }

    public function financiers()
    {
        // Statistiques financières
        $stats = [
            'total_revenus' => Paiement::sum('montant'),
            'revenus_mois' => Paiement::whereMonth('date_paiement', now()->month)->sum('montant'),
            'revenus_annee' => Paiement::whereYear('date_paiement', now()->year)->sum('montant'),
            'moyenne_paiement' => Paiement::avg('montant'),
            'nombre_paiements' => Paiement::count(),
        ];

        // Revenus mensuels pour les 12 derniers mois
        $monthlyRevenus = Paiement::where('date_paiement', '>=', now()->subMonths(12))
            ->selectRaw('to_char(date_paiement, \'YYYY-MM\') as month, SUM(montant) as total, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Répartition par type de paiement
        $paymentTypes = Paiement::selectRaw('mode_paiement, COUNT(*) as count, SUM(montant) as total')
            ->groupBy('mode_paiement')
            ->get();

        // Top clients par dépenses
        $topClients = Client::withSum('paiements', 'montant')
            ->orderBy('paiements_sum_montant', 'desc')
            ->take(10)
            ->get();

        return view('admin.rapports.financiers', compact('stats', 'monthlyRevenus', 'paymentTypes', 'topClients'));
    }

    public function occupation()
    {
        // Statistiques d'occupation
        $stats = [
            'total_logements' => Logement::count(),
            'logements_occupes' => Sejour::where('status', 'actif')->count(),
            'logements_disponibles' => Logement::count() - Sejour::where('status', 'actif')->count(),
            'taux_occupation' => Logement::count() > 0 ? (Sejour::where('status', 'actif')->count() / Logement::count()) * 100 : 0,
        ];

        // Occupation par résidence
        $occupationByResidence = DB::table('logements as l')
            ->leftJoin('sejours as s', function($join) {
                $join->on('l.id', '=', 's.logement_id')
                     ->where('s.status', '=', 'actif');
            })
            ->leftJoin('residences as r', 'l.residence_id', '=', 'r.id')
            ->selectRaw('r.nom as residence, COUNT(l.id) as total_logements, COUNT(s.id) as logements_occupes')
            ->groupBy('r.id', 'r.nom')
            ->get();

        // Tendance d'occupation (6 derniers mois)
        $occupationTrend = Sejour::where('created_at', '>=', now()->subMonths(6))
            ->selectRaw('to_char(created_at, \'YYYY-MM\') as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Durée moyenne des séjours
        $avgSejourDuration = Sejour::whereNotNull('date_sortie_reelle')
            ->selectRaw('AVG(date_sortie_reelle - date_entree) as avg_days')
            ->first()
            ->avg_days ?? 0;

        return view('admin.rapports.occupation', compact('stats', 'occupationByResidence', 'occupationTrend', 'avgSejourDuration'));
    }

    public function export(Request $request)
    {
        $type = $request->get('type', 'general');
        
        switch ($type) {
            case 'clients':
                return $this->exportClients();
            case 'contrats':
                return $this->exportContrats();
            case 'paiements':
                return $this->exportPaiements();
            case 'sejours':
                return $this->exportSejours();
            default:
                return back()->with('error', 'Type de rapport non valide');
        }
    }

    private function exportClients()
    {
        $clients = Client::with(['user', 'contrats', 'sejours'])->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="clients_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($clients) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['ID', 'Nom', 'Prénom', 'Email', 'Téléphone', 'CIN', 'Statut', 'Date Création']);

            foreach ($clients as $client) {
                fputcsv($file, [
                    $client->id,
                    $client->nom ?? 'N/A',
                    $client->prenom ?? 'N/A',
                    $client->email ?? 'N/A',
                    $client->telephone ?? 'N/A',
                    $client->cin ?? 'N/A',
                    $client->statut ?? 'N/A',
                    $client->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportContrats()
    {
        $contrats = Contrat::with(['client', 'logement'])->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="contrats_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($contrats) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Référence', 'Client', 'Logement', 'Type', 'Statut', 'Date Début', 'Date Fin', 'Montant']);

            foreach ($contrats as $contrat) {
                fputcsv($file, [
                    $contrat->reference,
                    $contrat->client ? $contrat->client->nom_complet : 'N/A',
                    $contrat->logement ? $contrat->logement->reference : 'N/A',
                    $contrat->type_contrat,
                    $contrat->status,
                    $contrat->date_debut->format('d/m/Y'),
                    $contrat->date_fin->format('d/m/Y'),
                    $contrat->montant_total ?? 0
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportPaiements()
    {
        $paiements = Paiement::with(['client', 'sejour'])->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="paiements_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($paiements) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Référence', 'Client', 'Montant', 'Mode', 'Date', 'Statut']);

            foreach ($paiements as $paiement) {
                fputcsv($file, [
                    $paiement->reference ?? 'N/A',
                    $paiement->client ? $paiement->client->nom_complet : 'N/A',
                    $paiement->montant,
                    $paiement->mode_paiement,
                    $paiement->date_paiement->format('d/m/Y'),
                    $paiement->statut ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportSejours()
    {
        $sejours = Sejour::with(['client', 'logement'])->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="sejours_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($sejours) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['ID', 'Client', 'Logement', 'Date Entrée', 'Date Sortie', 'Statut']);

            foreach ($sejours as $sejour) {
                fputcsv($file, [
                    $sejour->id,
                    $sejour->client ? $sejour->client->nom_complet : 'N/A',
                    $sejour->logement ? $sejour->logement->reference : 'N/A',
                    $sejour->date_entree->format('d/m/Y'),
                    $sejour->date_sortie_prevue->format('d/m/Y'),
                    $sejour->status
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
