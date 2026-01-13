<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OfflineController;

/*
|--------------------------------------------------------------------------
| API Routes - Mode Hors Ligne
|--------------------------------------------------------------------------
|
| Routes pour la gestion des données en mode hors ligne
|
*/

Route::middleware(['auth', 'role:client'])->prefix('api/offline')->name('api.offline.')->group(function () {
    
    // Sauvegarder des données en mode hors ligne
    Route::post('store', [OfflineController::class, 'storeOfflineData'])->name('store');
    
    // Récupérer les données à synchroniser
    Route::get('pending', [OfflineController::class, 'getPendingSync'])->name('pending');
    
    // Synchroniser les données hors ligne
    Route::post('sync/{data_id}', [OfflineController::class, 'syncOfflineData'])->name('sync');
    
    // Vérifier le statut de synchronisation
    Route::get('status', [OfflineController::class, 'syncStatus'])->name('status');
    
    // Synchronisation automatique (pour le Service Worker)
    Route::post('sync-payments', function (Request $request) {
        try {
            $client = auth()->user()->client;
            
            if (!$client) {
                return response()->json(['error' => 'Non autorisé'], 403);
            }

            // Logique de synchronisation des paiements
            $payments = $request->input('payments', []);
            $synced = [];
            
            foreach ($payments as $payment) {
                try {
                    $paiement = \App\Models\Paiement::create([
                        'client_id' => $client->id,
                        'sejour_id' => $payment['sejour_id'] ?? null,
                        'montant' => $payment['montant'],
                        'date_paiement' => $payment['date_paiement'] ?? now(),
                        'mode_paiement' => $payment['mode_paiement'] ?? 'especes',
                        'reference' => 'OFF-' . strtoupper(uniqid()),
                        'statut' => 'en_attente',
                        'notes' => 'Synchronisé depuis mode hors ligne',
                        'created_at' => $payment['created_at'] ?? now(),
                    ]);

                    // Générer le reçu
                    $recu = \App\Models\Recu::create([
                        'paiement_id' => $paiement->id,
                        'client_id' => $client->id,
                        'reference' => 'REC-OFF-' . strtoupper(uniqid()),
                        'montant' => $payment['montant'],
                        'date_paiement' => $payment['date_paiement'] ?? now(),
                        'mode_paiement' => $payment['mode_paiement'] ?? 'especes',
                        'type_recu' => 'paiement',
                        'status' => 'valide',
                        'hash_verification' => sha1($paiement->id . $payment['montant'] . time()),
                        'created_at' => now(),
                    ]);

                    $synced[] = [
                        'local_id' => $payment['id'],
                        'payment_id' => $paiement->id,
                        'receipt_id' => $recu->id,
                        'status' => 'success'
                    ];
                } catch (\Exception $e) {
                    $synced[] = [
                        'local_id' => $payment['id'],
                        'status' => 'error',
                        'error' => $e->getMessage()
                    ];
                }
            }
            
            return response()->json([
                'success' => true,
                'synced' => $synced,
                'total' => count($payments),
                'message' => 'Synchronisation terminée'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur de synchronisation',
                'message' => $e->getMessage()
            ], 500);
        }
    })->name('sync-payments');
    
    Route::post('sync-incidents', function (Request $request) {
        try {
            $client = auth()->user()->client;
            
            if (!$client) {
                return response()->json(['error' => 'Non autorisé'], 403);
            }

            $incidents = $request->input('incidents', []);
            $synced = [];
            
            foreach ($incidents as $incident) {
                try {
                    $newIncident = \App\Models\Incident::create([
                        'client_id' => $client->id,
                        'sejour_id' => $incident['sejour_id'] ?? null,
                        'logement_id' => $incident['logement_id'] ?? null,
                        'titre' => $incident['titre'],
                        'description' => $incident['description'],
                        'type' => $incident['type'] ?? 'maintenance',
                        'urgence' => $incident['urgence'] ?? 'medium',
                        'status' => 'ouvert',
                        'date_incident' => $incident['date_incident'] ?? now(),
                        'notes' => 'Synchronisé depuis mode hors ligne',
                        'created_at' => $incident['created_at'] ?? now(),
                    ]);

                    $synced[] = [
                        'local_id' => $incident['id'],
                        'incident_id' => $newIncident->id,
                        'status' => 'success'
                    ];
                } catch (\Exception $e) {
                    $synced[] = [
                        'local_id' => $incident['id'],
                        'status' => 'error',
                        'error' => $e->getMessage()
                    ];
                }
            }
            
            return response()->json([
                'success' => true,
                'synced' => $synced,
                'total' => count($incidents),
                'message' => 'Synchronisation terminée'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur de synchronisation',
                'message' => $e->getMessage()
            ], 500);
        }
    })->name('sync-incidents');
});
