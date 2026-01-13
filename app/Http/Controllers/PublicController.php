<?php

namespace App\Http\Controllers;

use App\Models\Logement;
use App\Models\Residence;
use App\Models\Sejour;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PublicController extends Controller
{
    /**
     * Page d'accueil publique
     */
    public function index()
    {
        // Récupérer les logements disponibles
        $logementsDisponibles = Logement::with(['residence'])
            ->where('status', 'libre')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // Récupérer les résidences
        $residences = Residence::withCount(['logements' => function($query) {
                $query->where('status', 'libre');
            }])
            ->orderBy('name')
            ->get();

        // Statistiques
        $stats = [
            'total_logements' => Logement::count(),
            'logements_disponibles' => Logement::where('status', 'libre')->count(),
            'total_residences' => Residence::count(),
            'clients_actifs' => \App\Models\Client::count(),
        ];

        return view('public.home', compact('logementsDisponibles', 'residences', 'stats'));
    }

    /**
     * Catalogue des logements
     */
    public function catalogue(Request $request)
    {
        $query = Logement::with(['residence'])
            ->where('status', 'libre');

        // Filtrer par résidence
        if ($request->filled('residence_id')) {
            $query->where('residence_id', $request->residence_id);
        }

        // Filtrer par type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filtrer par prix
        if ($request->filled('prix_min')) {
            $query->where('prix_mois', '>=', $request->prix_min);
        }
        if ($request->filled('prix_max')) {
            $query->where('prix_mois', '<=', $request->prix_max);
        }

        // Filtrer par surface
        if ($request->filled('surface_min')) {
            $query->where('surface', '>=', $request->surface_min);
        }
        if ($request->filled('surface_max')) {
            $query->where('surface', '<=', $request->surface_max);
        }

        // Filtrer par nombre de pièces
        if ($request->filled('nombre_pieces')) {
            $query->where('nombre_pieces', $request->nombre_pieces);
        }

        // Trier
        $sort = $request->get('sort', 'created_at');
        $order = $request->get('order', 'desc');
        
        $allowedSorts = ['created_at', 'prix_mois', 'surface', 'reference'];
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $order);
        }

        $logements = $query->paginate(12);

        // Récupérer les filtres pour le formulaire
        $residences = Residence::orderBy('name')->get();
        $types = Logement::distinct()->pluck('type')->filter()->sort();
        $prixRange = [
            'min' => Logement::where('status', 'libre')->min('prix_mois'),
            'max' => Logement::where('status', 'libre')->max('prix_mois')
        ];
        $surfaceRange = [
            'min' => Logement::where('status', 'libre')->min('surface'),
            'max' => Logement::where('status', 'libre')->max('surface')
        ];

        return view('public.catalogue', compact(
            'logements', 
            'residences', 
            'types', 
            'prixRange', 
            'surfaceRange'
        ));
    }

    /**
     * Détail d'un logement
     */
    public function showLogement($id)
    {
        $logement = Logement::with([
            'residence', 
            'sejours' => function($query) {
                $query->where('status', 'actif')
                      ->orWhere('status', 'a_venir')
                      ->orderBy('date_entree', 'desc');
            }
        ])
        ->where('id', $id)
        ->firstOrFail();

        // Logements similaires
        $logementsSimilaires = Logement::with(['residence'])
            ->where('id', '!=', $logement->id)
            ->where('residence_id', $logement->residence_id)
            ->where('status', 'libre')
            ->take(4)
            ->get();

        // Si pas de logements similaires dans la même résidence, prendre dans la même ville
        if ($logementsSimilaires->count() < 4) {
            $additional = Logement::with(['residence'])
                ->where('id', '!=', $logement->id)
                ->whereHas('residence', function($query) use ($logement) {
                    $query->where('city', $logement->residence->city);
                })
                ->where('status', 'libre')
                ->whereNotIn('id', $logementsSimilaires->pluck('id'))
                ->take(4 - $logementsSimilaires->count())
                ->get();
            
            $logementsSimilaires = $logementsSimilaires->concat($additional);
        }

        // Vérifier les disponibilités
        $disponibilites = $this->checkDisponibilites($logement);

        return view('public.logement-detail', compact(
            'logement', 
            'logementsSimilaires', 
            'disponibilites'
        ));
    }

    /**
     * Page de réservation
     */
    public function reservation($id)
    {
        $logement = Logement::with(['residence'])
            ->where('id', $id)
            ->where('status', 'libre')
            ->firstOrFail();

        return view('public.reservation', compact('logement'));
    }

    /**
     * Soumettre une réservation
     */
    public function submitReservation(Request $request, $id)
    {
        $logement = Logement::where('id', $id)
            ->where('status', 'libre')
            ->firstOrFail();

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'required|string|max:20',
            'date_entree' => 'required|date|after_or_equal:today',
            'date_sortie' => 'required|date|after:date_entree',
            'nombre_personnes' => 'required|integer|min:1|max:' . $logement->capacite,
            'message' => 'nullable|string|max:1000',
            'accepte_conditions' => 'required|accepted',
        ]);

        try {
            // Créer le client s'il n'existe pas
            $client = \App\Models\Client::firstOrCreate(
                ['email' => $validated['email']],
                [
                    'nom' => $validated['nom'],
                    'prenom' => $validated['prenom'],
                    'telephone' => $validated['telephone'],
                ]
            );

            // Créer le séjour
            $sejour = Sejour::create([
                'client_id' => $client->id,
                'logement_id' => $logement->id,
                'date_entree' => $validated['date_entree'],
                'date_sortie_prevue' => $validated['date_sortie'],
                'nombre_personnes' => $validated['nombre_personnes'],
                'status' => 'en_attente',
                'notes' => $validated['message'] ?? null,
            ]);

            // Envoyer les notifications
            $this->sendReservationNotifications($sejour, $validated);

            return redirect()->route('public.reservation.confirmation', $sejour->id)
                ->with('success', 'Votre demande de réservation a été envoyée avec succès !');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de la soumission de votre réservation. Veuillez réessayer.');
        }
    }

    /**
     * Page de confirmation de réservation
     */
    public function reservationConfirmation($id)
    {
        $sejour = Sejour::with(['client', 'logement.residence'])
            ->where('id', $id)
            ->firstOrFail();

        return view('public.reservation-confirmation', compact('sejour'));
    }

    /**
     * API pour vérifier les disponibilités
     */
    public function checkDisponibilitesApi(Request $request)
    {
        $request->validate([
            'logement_id' => 'required|exists:logements,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
        ]);

        $logement = Logement::findOrFail($request->logement_id);
        $disponible = $this->isLogementDisponible($logement, $request->date_debut, $request->date_fin);

        return response()->json([
            'disponible' => $disponible,
            'message' => $disponible 
                ? 'Le logement est disponible pour ces dates' 
                : 'Le logement n\'est pas disponible pour ces dates'
        ]);
    }

    /**
     * Vérifier les disponibilités d'un logement
     */
    private function checkDisponibilites($logement)
    {
        $disponibilites = [];
        $aujourdHui = Carbon::today();

        // Vérifier les 30 prochains jours
        for ($i = 0; $i < 30; $i++) {
            $date = $aujourdHui->copy()->addDays($i);
            $disponibilites[$date->format('Y-m-d')] = $this->isLogementDisponible(
                $logement, 
                $date->copy()->startOfDay(), 
                $date->copy()->endOfDay()
            );
        }

        return $disponibilites;
    }

    /**
     * Vérifier si un logement est disponible pour une période
     */
    private function isLogementDisponible($logement, $dateDebut, $dateFin)
    {
        // Vérifier si le logement est disponible
        if ($logement->status !== 'libre') {
            return false;
        }

        // Vérifier les séjours qui chevauchent la période
        $sejoursConflits = Sejour::where('logement_id', $logement->id)
            ->where(function($query) use ($dateDebut, $dateFin) {
                $query->where(function($q) use ($dateDebut, $dateFin) {
                    // Le séjour commence pendant la période demandée
                    $q->where('date_entree', '<=', $dateFin)
                      ->where('date_sortie_prevue', '>=', $dateDebut);
                });
            })
            ->whereIn('status', ['actif', 'a_venir', 'en_attente'])
            ->count();

        return $sejoursConflits === 0;
    }

    /**
     * Envoyer les notifications de réservation
     */
    private function sendReservationNotifications($sejour, $data)
    {
        try {
            // Notification à l'administrateur
            $adminEmail = config('app.admin_email', 'admin@example.com');
            
            \Mail::to($adminEmail)->send(new \App\Mail\NewReservationMail($sejour));
            
            // Notification au client
            if ($sejour->client) {
                \Mail::to($sejour->client->email)->send(new \App\Mail\ReservationConfirmationMail($sejour));
            }

            // Notification WhatsApp si configuré
            if (config('app.whatsapp_enabled')) {
                $this->sendWhatsAppNotification($sejour, $data);
            }

        } catch (\Exception $e) {
            \Log::error('Erreur envoi notification réservation: ' . $e->getMessage());
        }
    }

    /**
     * Envoyer notification WhatsApp
     */
    private function sendWhatsAppNotification($sejour, $data)
    {
        // Implémentation avec l'API WhatsApp
        // À configurer selon le provider choisi
        $message = "Nouvelle réservation: {$sejour->client->nom_complet} - {$sejour->logement->reference}";
        
        // Code pour envoyer via l'API WhatsApp
        // ...
    }
}
