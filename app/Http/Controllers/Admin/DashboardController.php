<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Logement;
use App\Models\Sejour;
use App\Models\Paiement;
use App\Models\Depense;
use App\Models\Incident;
use App\Models\Residence;
use App\Models\Client;
use App\Models\Reservation;
use App\Models\Notification as AppNotification; // Renommer pour éviter le conflit
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        // Statistiques complètes pour l'admin
        $totalLogements = Logement::count();
        $logementsLibres = Logement::where('status', 'libre')->count();
        $logementsOccupes = Logement::where('status', 'occupe')->count();
        $logementsMaintenance = Logement::where('status', 'maintenance')->count();
        $tauxOccupation = $totalLogements > 0 ? round(($logementsOccupes / $totalLogements) * 100, 2) : 0;

        // Séjours actifs
        $sejoursActifs = Sejour::where('status', 'actif')->count();
        $sejoursEnCours = $sejoursActifs; // Alias pour la nouvelle vue

        // Revenus du jour
        $revenusJour = Paiement::whereDate('date_paiement', today())->sum('montant');
        $revenusJourPrecedent = Paiement::whereDate('date_paiement', today()->subDay())->sum('montant');

        // Revenus du mois en cours
        $revenusMois = Paiement::whereMonth('date_paiement', now()->month)
            ->whereYear('date_paiement', now()->year)
            ->sum('montant');

        // Dépenses du jour
        $depensesJour = Depense::whereDate('date_depense', today())->sum('montant');
        $depensesJourPrecedent = Depense::whereDate('date_depense', today()->subDay())->sum('montant');

        // Dépenses du mois en cours
        $depensesMois = Depense::whereMonth('date_depense', now()->month)
            ->whereYear('date_depense', now()->year)
            ->sum('montant');

        // Résultat net du mois
        $resultatNetMois = $revenusMois - $depensesMois;

        // Revenus moyens par mois (6 derniers mois)
        $revenusMoyens = Paiement::where('date_paiement', '>=', Carbon::now()->subMonths(6))
            ->avg('montant') ?? 0;

        // Clients actifs
        $clientsActifs = Client::whereHas('sejours', function($query) {
            $query->where('status', 'actif');
        })->count();

        // Paiements en attente
        try {
            // Cherche la colonne de statut
            $columns = ['status', 'etat', 'statut', 'state'];
            $paiementsEnAttente = 0;

            foreach ($columns as $column) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('paiements', $column)) {
                    $paiementsEnAttente = Paiement::where($column, 'en_attente')->count();
                    break;
                }
            }

            if ($paiementsEnAttente === 0) {
                $paiementsEnAttente = Paiement::whereDate('created_at', today())->count();
            }
        } catch (\Exception $e) {
            $paiementsEnAttente = 0;
        }

        // Incidents ouverts
        $incidentsOuverts = Incident::whereIn('status', ['ouvert', 'en_cours'])->count();

        // Revenus des 12 derniers mois
        $revenusMensuels = Paiement::select(
                DB::raw('EXTRACT(MONTH FROM date_paiement) as mois'),
                DB::raw('EXTRACT(YEAR FROM date_paiement) as annee'),
                DB::raw('SUM(montant) as total')
            )
            ->where('date_paiement', '>=', Carbon::now()->subMonths(11)->startOfMonth())
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get();

        // Dépenses des 12 derniers mois
        $depensesMensuelles = Depense::select(
                DB::raw('EXTRACT(MONTH FROM date_depense) as mois'),
                DB::raw('EXTRACT(YEAR FROM date_depense) as annee'),
                DB::raw('SUM(montant) as total')
            )
            ->where('date_depense', '>=', Carbon::now()->subMonths(11)->startOfMonth())
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get();

        // Top 5 résidences par revenus
        $topResidences = DB::table('paiements')
            ->join('sejours', 'paiements.sejour_id', '=', 'sejours.id')
            ->join('logements', 'sejours.logement_id', '=', 'logements.id')
            ->join('residences', 'logements.residence_id', '=', 'residences.id')
            ->select('residences.name', DB::raw('SUM(paiements.montant) as total'))
            ->whereMonth('paiements.date_paiement', now()->month)
            ->whereYear('paiements.date_paiement', now()->year)
            ->groupBy('residences.id', 'residences.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Dépenses par catégorie
        $depensesParCategorie = Depense::select('categorie', DB::raw('SUM(montant) as total'))
            ->whereMonth('date_depense', now()->month)
            ->whereYear('date_depense', now()->year)
            ->groupBy('categorie')
            ->get();

        // Préparer les données pour le graphique
        $allMonths = collect();
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $allMonths->push($date->format('Y-m'));
        }

        $revenusArray = [];
        foreach ($revenusMensuels as $revenu) {
            $key = $revenu->annee . '-' . str_pad($revenu->mois, 2, '0', STR_PAD_LEFT);
            $revenusArray[$key] = $revenu->total;
        }

        $depensesArray = [];
        foreach ($depensesMensuelles as $depense) {
            $key = $depense->annee . '-' . str_pad($depense->mois, 2, '0', STR_PAD_LEFT);
            $depensesArray[$key] = $depense->total;
        }

        // Séjours à venir
        $sejoursAvenir = Sejour::with(['logement.residence', 'client'])
            ->where('status', 'actif')
            ->where('date_entree', '<=', Carbon::now()->addDays(7))
            ->where('date_entree', '>=', Carbon::now())
            ->whereNotNull('date_entree')
            ->whereNotNull('date_sortie_prevue')
            ->orderBy('date_entree')
            ->get();

        // Séjours se terminant
        $sejoursFinissant = Sejour::with(['logement.residence', 'client'])
            ->where('status', 'actif')
            ->where('date_sortie_prevue', '<=', Carbon::now()->addDays(7))
            ->where('date_sortie_prevue', '>=', Carbon::now())
            ->orderBy('date_sortie_prevue')
            ->get();

        // Arrivées et départs d'aujourd'hui
        $arriveesAujourdhui = Sejour::whereDate('date_entree', today())->count();
        $departsAujourdhui = Sejour::whereDate('date_sortie_prevue', today())->count();

        // Couleurs pour le camembert
        $colors = ['#3498db', '#2ecc71', '#f39c12', '#e74c3c', '#9b59b6', '#1abc9c'];

        // Formater les mois pour l'affichage en français
        $monthsFormatted = $allMonths->map(function($month) {
            return Carbon::createFromFormat('Y-m', $month)->translatedFormat('M y');
        })->toArray();

        // Incidents non résolus
        $incidentsNonResolus = Incident::whereIn('status', ['ouvert', 'en_cours'])
            ->with(['logement.residence'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Revenus du mois précédent pour la comparaison
        $revenusMoisPrecedent = Paiement::whereMonth('date_paiement', now()->subMonth()->month)
            ->whereYear('date_paiement', now()->subMonth()->year)
            ->sum('montant');

        // Calcul de la tendance de performance
        $performanceTrend = $revenusMoisPrecedent > 0 
            ? round((($revenusMois - $revenusMoisPrecedent) / $revenusMoisPrecedent) * 100, 2)
            : 0;

        // Alias pour la compatibilité avec la vue
        $revenueTrend = $performanceTrend;
        $monthlyRevenue = $revenusMois;
        $dailyRevenue = $revenusJour;
        $performance = $performanceTrend;
        $occupancyTrend = $performanceTrend; // Utilise la même logique
        $occupancyRate = $tauxOccupation;
        $occupiedUnits = $logementsOccupes;
        $availableUnits = $logementsLibres;
        $satisfactionTrend = 5; // Valeur par défaut
        $clientSatisfaction = 92; // Valeur par défaut
        $reviewsCount = 156; // Valeur par défaut
        $totalRevenue = $revenusMois;
        $totalExpenses = $depensesMois;
        $confirmedBookings = $sejoursActifs;
        $pendingBookings = $paiementsEnAttente;
        $cancelledBookings = 0; // Valeur par défaut

        // Activités récentes (exemple de données)
        $activitesRecentes = collect([
            (object)[
                'id' => 1,
                'titre' => 'Nouveau séjour créé',
                'title' => 'Nouveau séjour créé', // Ajout pour compatibilité
                'description' => 'M. Dupont a réservé le logement A101',
                'created_at' => now()->subMinutes(15),
                'type' => 'entry',
                'type_color' => 'primary',
                'icon' => 'calendar-plus',
                'lien' => '#',
                'user' => (object)['name' => 'Admin'] // Ajout pour compatibilité
            ],
            (object)[
                'id' => 2,
                'titre' => 'Paiement reçu',
                'title' => 'Paiement reçu', // Ajout pour compatibilité
                'description' => 'Paiement de 150,000 FCFA pour le séjour #1234',
                'created_at' => now()->subHours(2),
                'type' => 'payment',
                'type_color' => 'success',
                'icon' => 'credit-card',
                'lien' => '#',
                'user' => (object)['name' => 'Admin'] // Ajout pour compatibilité
            ],
            (object)[
                'id' => 3,
                'titre' => 'Incident signalé',
                'title' => 'Incident signalé', // Ajout pour compatibilité
                'description' => 'Problème de plomberie dans le logement B203',
                'created_at' => now()->subHours(5),
                'type' => 'incident',
                'type_color' => 'danger',
                'icon' => 'exclamation-triangle',
                'lien' => '#',
                'user' => (object)['name' => 'Admin'] // Ajout pour compatibilité
            ],
            (object)[
                'id' => 4,
                'titre' => 'Départ enregistré',
                'title' => 'Départ enregistré', // Ajout pour compatibilité
                'description' => 'Client a quitté le logement C305',
                'created_at' => now()->subDays(1),
                'type' => 'departure',
                'type_color' => 'warning',
                'icon' => 'sign-out-alt',
                'lien' => '#',
                'user' => (object)['name' => 'Admin'] // Ajout pour compatibilité
            ],
            (object)[
                'id' => 5,
                'titre' => 'Maintenance planifiée',
                'title' => 'Maintenance planifiée', // Ajout pour compatibilité
                'description' => 'Révision annuelle de la climatisation',
                'created_at' => now()->subDays(2),
                'type' => 'maintenance',
                'type_color' => 'info',
                'icon' => 'tools',
                'lien' => '#',
                'user' => (object)['name' => 'Admin'] // Ajout pour compatibilité
            ]
        ]);

        $recentActivities = $activitesRecentes;

        // Revenus additionnels pour le tableau de métriques
        $todayRevenue = $revenusJour;
        $yesterdayRevenue = $revenusJourPrecedent;
        $weekRevenue = Paiement::whereBetween('date_paiement', [now()->startOfWeek(), now()->endOfWeek()])->sum('montant');
        $monthRevenue = $revenusMois;
        
        // Calcul de la croissance des revenus
        $revenueGrowth = $yesterdayRevenue > 0 
            ? round((($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100, 2)
            : 0;
        
        // Réservations du jour et d'hier
        $todayBookings = Sejour::whereDate('created_at', today())->count();
        $yesterdayBookings = Sejour::whereDate('created_at', today()->subDay())->count();
        
        // Réservations de la semaine et du mois
        $weekBookings = Sejour::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $monthBookings = Sejour::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        
        // Calcul de la croissance des réservations
        $bookingGrowth = $yesterdayBookings > 0 
            ? round((($todayBookings - $yesterdayBookings) / $yesterdayBookings) * 100, 2)
            : 0;
        
        // Clients du jour et d'hier
        $todayClients = Client::whereDate('created_at', today())->count();
        $yesterdayClients = Client::whereDate('created_at', today()->subDay())->count();
        
        // Clients de la semaine et du mois
        $weekClients = Client::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $monthClients = Client::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        
        // Calcul de la croissance des clients
        $clientGrowth = $yesterdayClients > 0 
            ? round((($todayClients - $yesterdayClients) / $yesterdayClients) * 100, 2)
            : 0;
        
        // Incidents du jour et d'hier
        $todayIncidents = Incident::whereDate('created_at', today())->count();
        $yesterdayIncidents = Incident::whereDate('created_at', today()->subDay())->count();
        
        // Incidents de la semaine et du mois
        $weekIncidents = Incident::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $monthIncidents = Incident::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        
        // Calcul de la croissance des incidents (note: croissance négative est bonne pour les incidents)
        $incidentGrowth = $yesterdayIncidents > 0 
            ? round((($todayIncidents - $yesterdayIncidents) / $yesterdayIncidents) * 100, 2)
            : 0;
        
        // Taux d'occupation par période
        $todayOccupancy = $totalLogements > 0 ? round(($logementsOccupes / $totalLogements) * 100, 2) : 0;
        $yesterdayOccupancy = $todayOccupancy; // Simplifié pour l'exemple
        $weekOccupancy = $todayOccupancy; // Simplifié pour l'exemple
        $monthOccupancy = $tauxOccupation;
        
        // Dépenses par période
        $todayExpenses = $depensesJour;
        $yesterdayExpenses = $depensesJourPrecedent;
        $weekExpenses = Depense::whereBetween('date_depense', [now()->startOfWeek(), now()->endOfWeek()])->sum('montant');
        $monthExpenses = $depensesMois;
        
        // Croissance des dépenses
        $expenseGrowth = $yesterdayExpenses > 0 
            ? round((($todayExpenses - $yesterdayExpenses) / $yesterdayExpenses) * 100, 2)
            : 0;

        // Préparer les données pour les graphiques
        $revenueLabels = $monthsFormatted;
        $revenueData = array_values($revenusArray);
        $expenseData = array_values($depensesArray);

        // Alertes importantes (exemple de données)
        $alerts = collect([
            (object)[
                'id' => 1,
                'type' => 'warning',
                'priority' => 'medium',
                'title' => 'Paiements en attente',
                'message' => '3 paiements en attente de validation',
                'description' => '3 paiements en attente de validation', // Ajout pour compatibilité
                'created_at' => now()->subHours(1),
                'icon' => 'exclamation-triangle',
                'action_url' => route('admin.paiements.index')
            ],
            (object)[
                'id' => 2,
                'type' => 'danger',
                'priority' => 'high',
                'title' => 'Incident critique',
                'message' => '1 incident critique non résolu',
                'description' => '1 incident critique non résolu dans le logement B203', // Ajout pour compatibilité
                'created_at' => now()->subHours(3),
                'icon' => 'exclamation-circle',
                'action_url' => route('admin.incidents.index')
            ],
            (object)[
                'id' => 3,
                'type' => 'info',
                'priority' => 'low',
                'title' => 'Maintenance planifiée',
                'message' => 'Maintenance planifiée demain',
                'description' => 'Maintenance planifiée demain pour la climatisation', // Ajout pour compatibilité
                'created_at' => now()->subDays(1),
                'icon' => 'info-circle',
                'action_url' => route('admin.logements.index')
            ]
        ]);

        // Séjours à venir (pour le dashboard)
        $upcomingArrivals = $sejoursAvenir;

        // Séjours en cours (pour le dashboard)
        $currentStays = Sejour::with(['client', 'logement.residence'])
            ->where('status', 'actif')
            ->orderBy('date_entree', 'desc')
            ->take(10)
            ->get();

        // Notifications récentes - Utiliser AppNotification pour éviter le conflit
        try {
            if (class_exists(AppNotification::class)) {
                $recentNotifications = AppNotification::latest()->take(5)->get();
            } else {
                $recentNotifications = collect();
            }
        } catch (\Exception $e) {
            $recentNotifications = collect();
        }

        return view('admin.dashboard.index', compact(
            'totalLogements',
            'logementsLibres',
            'logementsOccupes',
            'logementsMaintenance',
            'tauxOccupation',
            'sejoursActifs',
            'sejoursEnCours',
            'revenusJour',
            'revenusJourPrecedent',
            'revenusMois',
            'depensesJour',
            'depensesJourPrecedent',
            'depensesMois',
            'resultatNetMois',
            'revenusMoyens',
            'clientsActifs',
            'paiementsEnAttente',
            'incidentsOuverts',
            'revenusMensuels',
            'depensesMensuelles',
            'topResidences',
            'depensesParCategorie',
            'allMonths',
            'revenusArray',
            'depensesArray',
            'sejoursAvenir',
            'sejoursFinissant',
            'arriveesAujourdhui',
            'departsAujourdhui',
            'colors',
            'monthsFormatted',
            'incidentsNonResolus',
            'revenusMoisPrecedent',
            'performanceTrend',
            'revenueTrend',
            'monthlyRevenue',
            'dailyRevenue',
            'performance',
            'occupancyTrend',
            'occupancyRate',
            'occupiedUnits',
            'availableUnits',
            'satisfactionTrend',
            'clientSatisfaction',
            'reviewsCount',
            'totalRevenue',
            'totalExpenses',
            'confirmedBookings',
            'pendingBookings',
            'cancelledBookings',
            'recentActivities',
            'activitesRecentes',
            'alerts',
            'upcomingArrivals',
            'currentStays',
            'todayRevenue',
            'yesterdayRevenue',
            'weekRevenue',
            'monthRevenue',
            'revenueGrowth',
            'todayBookings',
            'yesterdayBookings',
            'weekBookings',
            'monthBookings',
            'bookingGrowth',
            'todayClients',
            'yesterdayClients',
            'weekClients',
            'monthClients',
            'clientGrowth',
            'todayIncidents',
            'yesterdayIncidents',
            'weekIncidents',
            'monthIncidents',
            'incidentGrowth',
            'todayOccupancy',
            'yesterdayOccupancy',
            'weekOccupancy',
            'monthOccupancy',
            'todayExpenses',
            'yesterdayExpenses',
            'weekExpenses',
            'monthExpenses',
            'expenseGrowth',
            'revenueLabels',
            'revenueData',
            'expenseData',
            'recentNotifications'
        ));
    }

    public function managerDashboard()
    {
        // Dashboard simplifié pour le gestionnaire
        $totalLogements = Logement::count();
        $logementsLibres = Logement::where('status', 'libre')->count();
        $logementsOccupes = Logement::where('status', 'occupe')->count();
        $logementsMaintenance = Logement::where('status', 'maintenance')->count();
        $tauxOccupation = $totalLogements > 0 ? round(($logementsOccupes / $totalLogements) * 100, 2) : 0;

        // Séjours actifs
        $sejoursActifs = Sejour::where('status', 'actif')->count();
        $sejoursEnCours = $sejoursActifs;

        // Revenus du mois (gestionnaire voit seulement les totaux)
        $revenusMois = Paiement::whereMonth('date_paiement', now()->month)
            ->whereYear('date_paiement', now()->year)
            ->sum('montant');

        // Revenus du jour
        $revenusJour = Paiement::whereDate('date_paiement', today())->sum('montant');

        // Dépenses du mois
        $depensesMois = Depense::whereMonth('date_depense', now()->month)
            ->whereYear('date_depense', now()->year)
            ->sum('montant');

        // Dépenses du jour
        $depensesJour = Depense::whereDate('date_depense', today())->sum('montant');

        // Résultat net
        $resultatNetMois = $revenusMois - $depensesMois;

        // Clients actifs
        $clientsActifs = Client::whereHas('sejours', function($query) {
            $query->where('status', 'actif');
        })->count();

        // Paiements en attente
        try {
            $paiementsEnAttente = 0;
            $columns = ['status', 'etat', 'statut', 'state'];

            foreach ($columns as $column) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('paiements', $column)) {
                    $paiementsEnAttente = Paiement::where($column, 'en_attente')->count();
                    break;
                }
            }
        } catch (\Exception $e) {
            $paiementsEnAttente = 0;
        }

        // Séjours à venir (7 jours)
        $sejoursAvenir = Sejour::with(['logement.residence', 'client'])
            ->where('status', 'actif')
            ->where('date_entree', '<=', Carbon::now()->addDays(7))
            ->where('date_entree', '>=', Carbon::now())
            ->orderBy('date_entree')
            ->limit(5)
            ->get();

        // Séjours se terminant (7 jours)
        $sejoursFinissant = Sejour::with(['logement.residence', 'client'])
            ->where('status', 'actif')
            ->where('date_sortie_prevue', '<=', Carbon::now()->addDays(7))
            ->where('date_sortie_prevue', '>=', Carbon::now())
            ->orderBy('date_sortie_prevue')
            ->limit(5)
            ->get();

        // Incidents non résolus
        $incidentsNonResolus = Incident::where('status', '!=', 'resolu')
            ->with(['logement.residence'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Incidents ouverts
        $incidentsOuverts = $incidentsNonResolus->count();

        // Activités récentes (version simplifiée)
        $activitesRecentes = collect([
            (object)[
                'titre' => 'Nouveau séjour',
                'description' => 'Un nouveau séjour a été créé',
                'created_at' => now()->subHours(3),
                'type' => 'entry',
                'lien' => '#'
            ],
            (object)[
                'titre' => 'Paiement effectué',
                'description' => 'Paiement reçu pour un séjour',
                'created_at' => now()->subHours(8),
                'type' => 'payment',
                'lien' => '#'
            ]
        ]);

        return view('manager.dashboard.index', compact(
            'totalLogements',
            'logementsLibres',
            'logementsOccupes',
            'logementsMaintenance',
            'tauxOccupation',
            'sejoursActifs',
            'sejoursEnCours',
            'revenusMois',
            'revenusJour',
            'depensesMois',
            'depensesJour',
            'resultatNetMois',
            'clientsActifs',
            'paiementsEnAttente',
            'sejoursAvenir',
            'sejoursFinissant',
            'incidentsNonResolus',
            'incidentsOuverts',
            'activitesRecentes'
        ));
    }

    // Méthode index redirige vers le bon dashboard
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return $this->adminDashboard();
        } elseif ($user->role === 'manager') {
            return $this->managerDashboard();
        } elseif ($user->role === 'guardian') {
            return $this->guardianDashboard();
        }

        // Par défaut, rediriger vers le dashboard admin
        return $this->adminDashboard();
    }



    // API pour les données en temps réel
    public function getDashboardStats()
    {
        $user = auth()->user();

        $stats = [
            'totalLogements' => Logement::count(),
            'logementsOccupes' => Logement::where('status', 'occupe')->count(),
            'logementsLibres' => Logement::where('status', 'libre')->count(),
            'sejoursActifs' => Sejour::where('status', 'actif')->count(),
            'revenusJour' => Paiement::whereDate('date_paiement', today())->sum('montant'),
            'depensesJour' => Depense::whereDate('date_depense', today())->sum('montant'),
            'paiementsEnAttente' => 0,
            'incidentsOuverts' => Incident::whereIn('status', ['ouvert', 'en_cours'])->count(),
            'updated_at' => now()->toDateTimeString()
        ];

        // Paiements en attente
        try {
            $columns = ['status', 'etat', 'statut', 'state'];
            foreach ($columns as $column) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('paiements', $column)) {
                    $stats['paiementsEnAttente'] = Paiement::where($column, 'en_attente')->count();
                    break;
                }
            }
        } catch (\Exception $e) {
            $stats['paiementsEnAttente'] = 0;
        }

        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    // API pour les graphiques
    public function getChartData(Request $request)
    {
        $period = $request->get('period', 12); // 12 mois par défaut

        $revenus = Paiement::select(
                DB::raw('EXTRACT(MONTH FROM date_paiement) as mois'),
                DB::raw('EXTRACT(YEAR FROM date_paiement) as annee'),
                DB::raw('SUM(montant) as total')
            )
            ->where('date_paiement', '>=', Carbon::now()->subMonths($period - 1)->startOfMonth())
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get();

        $depenses = Depense::select(
                DB::raw('EXTRACT(MONTH FROM date_depense) as mois'),
                DB::raw('EXTRACT(YEAR FROM date_depense) as annee'),
                DB::raw('SUM(montant) as total')
            )
            ->where('date_depense', '>=', Carbon::now()->subMonths($period - 1)->startOfMonth())
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get();

        // Préparer les labels
        $labels = [];
        $revenusData = [];
        $depensesData = [];

        for ($i = $period - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $key = $date->format('Y-m');
            $labels[] = $date->translatedFormat('M y');

            $revenu = $revenus->where('annee', $date->year)
                ->where('mois', $date->month)
                ->first();
            $revenusData[] = $revenu ? $revenu->total : 0;

            $depense = $depenses->where('annee', $date->year)
                ->where('mois', $date->month)
                ->first();
            $depensesData[] = $depense ? $depense->total : 0;
        }

        return response()->json([
            'success' => true,
            'labels' => $labels,
            'revenus' => $revenusData,
            'depenses' => $depensesData
        ]);
    }
}
