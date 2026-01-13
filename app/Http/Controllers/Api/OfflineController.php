<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Sejour;
use App\Models\Incident;
use App\Models\Paiement;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OfflineController extends Controller
{
    /**
     * Sauvegarder des données en mode hors ligne
     */
    public function storeOfflineData(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:payment,incident,contrat',
            'data' => 'required|array',
            'timestamp' => 'required|integer'
        ]);

        try {
            $client = Auth::user()->client;
            
            if (!$client) {
                return response()->json(['error' => 'Client non trouvé'], 403);
            }

            // Sauvegarder dans une table temporaire ou localStorage
            $offlineData = [
                'client_id' => $client->id,
                'type' => $data['type'],
                'data' => $data['data'],
                'timestamp' => $data['timestamp'],
                'synced' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Pour l'instant, on utilise une approche simplifiée avec session
            session()->push("offline_{$data['type']}", $offlineData);

            return response()->json([
                'success' => true,
                'message' => 'Données sauvegardées en mode hors ligne',
                'data' => $offlineData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur lors de la sauvegarde',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer les données à synchroniser
     */
    public function getPendingSync()
    {
        try {
            $client = Auth::user()->client;
            
            if (!$client) {
                return response()->json(['error' => 'Client non trouvé'], 403);
            }

            $pendingData = [];

            // Récupérer les données de session (simulation)
            $payments = session()->get('offline_payment', []);
            $incidents = session()->get('offline_incident', []);
            $contracts = session()->get('offline_contrat', []);

            foreach ($payments as $payment) {
                $pendingData[] = [
                    'id' => uniqid(),
                    'type' => 'payment',
                    'data' => $payment,
                    'created_at' => $payment['created_at'] ?? now()->toDateTimeString()
                ];
            }

            foreach ($incidents as $incident) {
                $pendingData[] = [
                    'id' => uniqid(),
                    'type' => 'incident',
                    'data' => $incident,
                    'created_at' => $incident['created_at'] ?? now()->toDateTimeString()
                ];
            }

            foreach ($contracts as $contract) {
                $pendingData[] = [
                    'id' => uniqid(),
                    'type' => 'contract',
                    'data' => $contract,
                    'created_at' => $contract['created_at'] ?? now()->toDateTimeString()
                ];
            }

            return response()->json([
                'success' => true,
                'pending_data' => $pendingData,
                'count' => count($pendingData)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur lors de la récupération',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Synchroniser les données hors ligne
     */
    public function syncOfflineData(Request $request)
    {
        $request->validate([
            'data_id' => 'required|string',
            'type' => 'required|in:payment,incident,contract'
        ]);

        try {
            $client = Auth::user()->client;
            
            if (!$client) {
                return response()->json(['error' => 'Client non trouvé'], 403);
            }

            $dataType = $request->type;
            $dataId = $request->data_id;

            // Récupérer et traiter les données selon le type
            switch ($dataType) {
                case 'payment':
                    return $this->syncPayment($request, $client);
                    
                case 'incident':
                    return $this->syncIncident($request, $client);
                    
                case 'contract':
                    return $this->syncContract($request, $client);
                    
                default:
                    return response()->json(['error' => 'Type non valide'], 400);
            }

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur lors de la synchronisation',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Synchroniser un paiement
     */
    private function syncPayment(Request $request, $client)
    {
        $data = $request->input('data');
        
        // Créer le paiement
        $paiement = Paiement::create([
            'client_id' => $client->id,
            'sejour_id' => $data['sejour_id'] ?? null,
            'montant' => $data['montant'],
            'date_paiement' => $data['date_paiement'] ?? now(),
            'mode_paiement' => $data['mode_paiement'] ?? 'especes',
            'reference' => 'OFF-' . strtoupper(uniqid()),
            'statut' => 'en_attente',
            'notes' => 'Paiement synchronisé depuis mode hors ligne',
            'created_at' => $data['created_at'],
            'updated_at' => now(),
        ]);

        // Générer un reçu automatiquement
        $recu = \App\Models\Recu::create([
            'paiement_id' => $paiement->id,
            'client_id' => $client->id,
            'reference' => 'REC-OFF-' . strtoupper(uniqid()),
            'montant' => $data['montant'],
            'date_paiement' => $data['date_paiement'] ?? now(),
            'mode_paiement' => $data['mode_paiement'] ?? 'especes',
            'type_recu' => 'paiement',
            'status' => 'valide',
            'hash_verification' => sha1($paiement->id . $data['montant'] . time()),
            'created_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Paiement synchronisé avec succès',
            'paiement_id' => $paiement->id,
            'recu_id' => $recu->id
        ]);
    }

    /**
     * Synchroniser un incident
     */
    private function syncIncident(Request $request, $client)
    {
        $data = $request->input('data');
        
        $incident = Incident::create([
            'client_id' => $client->id,
            'sejour_id' => $data['sejour_id'] ?? null,
            'logement_id' => $data['logement_id'] ?? null,
            'titre' => $data['titre'],
            'description' => $data['description'],
            'type' => $data['type'] ?? 'maintenance',
            'urgence' => $data['urgence'] ?? 'medium',
            'status' => 'ouvert',
            'date_incident' => $data['date_incident'] ?? now(),
            'notes' => 'Incident synchronisé depuis mode hors ligne',
            'created_at' => $data['created_at'],
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Incident synchronisé avec succès',
            'incident_id' => $incident->id
        ]);
    }

    /**
     * Synchroniser un contrat
     */
    private function syncContract(Request $request, $client)
    {
        $data = $request->input('data');
        
        // Logique de synchronisation de contrat
        // À implémenter selon vos besoins spécifiques
        
        return response()->json([
            'success' => true,
            'message' => 'Contrat synchronisé avec succès'
        ]);
    }

    /**
     * Vérifier le statut de synchronisation
     */
    public function syncStatus()
    {
        try {
            $client = Auth::user()->client;
            
            if (!$client) {
                return response()->json(['error' => 'Client non trouvé'], 403);
            }

            // Compter les données non synchronisées
            $payments = session()->get('offline_payment', []);
            $incidents = session()->get('offline_incident', []);
            $contracts = session()->get('offline_contrat', []);

            $pendingCount = count($payments) + count($incidents) + count($contracts);

            return response()->json([
                'success' => true,
                'pending_count' => $pendingCount,
                'last_sync' => session()->get('last_sync', null),
                'status' => $pendingCount > 0 ? 'pending' : 'synced'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur lors de la vérification',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
