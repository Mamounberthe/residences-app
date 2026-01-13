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

class SearchController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = $request->get('q');
        $type = $request->get('type', 'all');
        
        $results = [];
        
        if ($query && strlen($query) >= 2) {
            switch ($type) {
                case 'clients':
                    $results = $this->searchClients($query);
                    break;
                case 'contrats':
                    $results = $this->searchContrats($query);
                    break;
                case 'sejours':
                    $results = $this->searchSejours($query);
                    break;
                case 'paiements':
                    $results = $this->searchPaiements($query);
                    break;
                case 'logements':
                    $results = $this->searchLogements($query);
                    break;
                case 'reservations':
                    $results = $this->searchReservations($query);
                    break;
                default:
                    $results = $this->searchAll($query);
                    break;
            }
        }
        
        return view('admin.search.index', compact('results', 'query', 'type'));
    }

    private function searchClients($query)
    {
        return Client::where(function ($q) use ($query) {
            $q->where('nom', 'LIKE', "%{$query}%")
              ->orWhere('prenom', 'LIKE', "%{$query}%")
              ->orWhere('email', 'LIKE', "%{$query}%")
              ->orWhere('telephone', 'LIKE', "%{$query}%")
              ->orWhere('cin', 'LIKE', "%{$query}%");
        })
        ->with(['user', 'contrats', 'sejours'])
        ->limit(20)
        ->get()
        ->map(function ($client) {
            return [
                'type' => 'client',
                'title' => $client->nom_complet,
                'subtitle' => $client->email,
                'url' => route('admin.clients.show', $client),
                'data' => $client
            ];
        });
    }

    private function searchContrats($query)
    {
        return Contrat::where(function ($q) use ($query) {
            $q->where('reference', 'LIKE', "%{$query}%")
              ->orWhere('type_contrat', 'LIKE', "%{$query}%")
              ->orWhere('status', 'LIKE', "%{$query}%");
        })
        ->with(['client', 'logement'])
        ->limit(20)
        ->get()
        ->map(function ($contrat) {
            return [
                'type' => 'contrat',
                'title' => $contrat->reference,
                'subtitle' => $contrat->client ? $contrat->client->nom_complet : 'N/A',
                'url' => route('contrats.show', $contrat),
                'data' => $contrat
            ];
        });
    }

    private function searchSejours($query)
    {
        return Sejour::where(function ($q) use ($query) {
            $q->where('reference', 'LIKE', "%{$query}%")
              ->orWhere('status', 'LIKE', "%{$query}%");
        })
        ->with(['client', 'logement'])
        ->limit(20)
        ->get()
        ->map(function ($sejour) {
            return [
                'type' => 'sejour',
                'title' => 'Séjour #' . $sejour->id,
                'subtitle' => $sejour->client ? $sejour->client->nom_complet : 'N/A',
                'url' => route('sejours.show', $sejour),
                'data' => $sejour
            ];
        });
    }

    private function searchPaiements($query)
    {
        return Paiement::where(function ($q) use ($query) {
            $q->where('reference', 'LIKE', "%{$query}%")
              ->orWhere('mode_paiement', 'LIKE', "%{$query}%")
              ->orWhere('statut', 'LIKE', "%{$query}%");
        })
        ->with(['client', 'sejour'])
        ->limit(20)
        ->get()
        ->map(function ($paiement) {
            return [
                'type' => 'paiement',
                'title' => $paiement->reference ?? 'Paiement #' . $paiement->id,
                'subtitle' => number_format($paiement->montant, 0, ',', ' ') . ' FCFA',
                'url' => route('paiements.show', $paiement),
                'data' => $paiement
            ];
        });
    }

    private function searchLogements($query)
    {
        return Logement::where(function ($q) use ($query) {
            $q->where('reference', 'LIKE', "%{$query}%")
              ->orWhere('type', 'LIKE', "%{$query}%")
              ->orWhere('statut', 'LIKE', "%{$query}%");
        })
        ->with(['residence'])
        ->limit(20)
        ->get()
        ->map(function ($logement) {
            return [
                'type' => 'logement',
                'title' => $logement->reference,
                'subtitle' => $logement->type . ' - ' . ($logement->residence ? $logement->residence->nom : 'N/A'),
                'url' => route('logements.show', $logement),
                'data' => $logement
            ];
        });
    }

    private function searchReservations($query)
    {
        return Reservation::where(function ($q) use ($query) {
            $q->where('reference', 'LIKE', "%{$query}%")
              ->orWhere('statut', 'LIKE', "%{$query}%");
        })
        ->with(['client', 'logement'])
        ->limit(20)
        ->get()
        ->map(function ($reservation) {
            return [
                'type' => 'reservation',
                'title' => $reservation->reference ?? 'Réservation #' . $reservation->id,
                'subtitle' => $reservation->client ? $reservation->client->nom_complet : 'N/A',
                'url' => route('reservations.show', $reservation),
                'data' => $reservation
            ];
        });
    }

    private function searchAll($query)
    {
        $results = collect();
        
        $results = $results->merge($this->searchClients($query));
        $results = $results->merge($this->searchContrats($query));
        $results = $results->merge($this->searchSejours($query));
        $results = $results->merge($this->searchPaiements($query));
        $results = $results->merge($this->searchLogements($query));
        $results = $results->merge($this->searchReservations($query));
        
        return $results->take(50);
    }

    public function apiSearch(Request $request)
    {
        $query = $request->get('q');
        $type = $request->get('type', 'clients');
        
        if (!$query || strlen($query) < 2) {
            return response()->json([]);
        }
        
        $results = [];
        
        switch ($type) {
            case 'clients':
                $results = Client::where(function ($q) use ($query) {
                    $q->where('nom', 'LIKE', "%{$query}%")
                      ->orWhere('prenom', 'LIKE', "%{$query}%")
                      ->orWhere('email', 'LIKE', "%{$query}%");
                })
                ->limit(10)
                ->get(['id', 'nom', 'prenom', 'email', 'telephone']);
                break;
            case 'logements':
                $results = Logement::where('reference', 'LIKE', "%{$query}%")
                    ->with(['residence'])
                    ->limit(10)
                    ->get(['id', 'reference', 'type', 'residence_id']);
                break;
        }
        
        return response()->json($results);
    }
}
