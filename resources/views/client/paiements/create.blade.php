@extends('layouts.app')

@section('title', 'Déclarer un Paiement')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('client.paiements.index') }}">Mes Paiements</a></li>
<li class="breadcrumb-item active">Déclarer un Paiement</li>
@endsection

@section('page-title', 'Déclarer un Paiement')
@section('page-subtitle', 'Enregistrez votre paiement manuellement')

@section('content')
<div class="container-fluid">
    <!-- Alertes de mode hors ligne -->
    <div id="offline-alert" class="alert alert-warning alert-dismissible fade show" style="display: none;">
        <i class="fas fa-wifi me-2"></i>
        <strong>Mode Hors Ligne:</strong> Votre paiement sera sauvegardé localement et synchronisé dès le retour d'Internet.
        <button type="button" class="btn-close" data-bs-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>

    <!-- Formulaire de déclaration de paiement -->
    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            <div class="card shadow">
                <div class="card-header border-left-warning">
                    <h5 class="mb-0">
                        <i class="fas fa-money-bill-wave me-2"></i>
                        Déclaration de Paiement
                    </h5>
                </div>
                <div class="card-body">
                    <form id="payment-form" method="POST" action="{{ route('client.paiements.store') }}">
                        @csrf
                        
                        <!-- Informations du séjour -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Séjour concerné *</label>
                                <select name="sejour_id" class="form-select" required>
                                    <option value="">Sélectionner un séjour</option>
                                    @foreach(auth()->user()->client->sejoursActifs as $sejour)
                                        <option value="{{ $sejour->id }}">
                                            {{ $sejour->logement->reference }} - 
                                            {{ $sejour->date_entree->format('d/m/Y') }} au 
                                            {{ $sejour->date_sortie_prevue->format('d/m/Y') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Type de logement</label>
                                <input type="text" class="form-control" readonly 
                                       value="{{ isset($sejour) ? $sejour->logement->type : '' }}">
                            </div>
                        </div>

                        <!-- Montant et devise -->
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <label class="form-label">Montant payé (FCFA) *</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </span>
                                    <input type="number" name="montant" class="form-control" 
                                           placeholder="Ex: 150000" step="100" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Devise</label>
                                <input type="text" class="form-control" value="FCFA" readonly>
                            </div>
                        </div>

                        <!-- Date et mode de paiement -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Date du paiement *</label>
                                <input type="date" name="date_paiement" class="form-control" 
                                       value="{{ old('date_paiement') ?? date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mode de paiement *</label>
                                <select name="mode_paiement" class="form-select" required>
                                    <option value="">Sélectionner...</option>
                                    <option value="especes">Espèces</option>
                                    <option value="orange_money">Orange Money</option>
                                    <option value="mtn">MTN Mobile Money</option>
                                    <option value="wave">Wave</option>
                                    <option value="virement">Virement bancaire</option>
                                    <option value="cheque">Chèque</option>
                                    <option value="autre">Autre</option>
                                </select>
                            </div>
                        </div>

                        <!-- Référence de transaction -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Référence de transaction</label>
                                <input type="text" name="reference_paiement" class="form-control" 
                                       placeholder="Numéro de transaction" value="{{ old('reference_paiement') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Numéro de téléphone (pour mobile money)</label>
                                <input type="tel" name="telephone_paiement" class="form-control" 
                                       placeholder="+221 XX XX XX XX" value="{{ old('telephone_paiement') }}">
                            </div>
                        </div>

                        <!-- Preuve de paiement -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <label class="form-label">Preuve de paiement</label>
                                <div class="border rounded p-3 bg-light">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label small">Photo du reçu (optionnel)</label>
                                                <input type="file" name="photo_recu" class="form-control" 
                                                       accept="image/*" capture="camera">
                                                <small class="text-muted">Prendre une photo du reçu</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label small">Lieu du paiement</label>
                                                <input type="text" name="lieu_paiement" class="form-control" 
                                                       placeholder="Agence, guichet, etc." value="{{ old('lieu_paiement') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small">Description supplémentaire</label>
                                        <textarea name="description_paiement" class="form-control" rows="3" 
                                                  placeholder="Détails supplémentaires sur le paiement">{{ old('description_paiement') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations émetteur -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="mb-3">
                                    <i class="fas fa-user me-2"></i>
                                    Informations de l'émetteur (si différent du locataire)
                                </h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">Nom complet</label>
                                        <input type="text" name="emetteur_nom" class="form-control" 
                                               placeholder="Nom de la personne qui a payé" value="{{ old('emetteur_nom') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Téléphone</label>
                                        <input type="tel" name="emetteur_telephone" class="form-control" 
                                               placeholder="Contact de l'émetteur" value="{{ old('emetteur_telephone') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Relation</label>
                                        <select name="emetteur_relation" class="form-select">
                                            <option value="">Sélectionner...</option>
                                            <option value="locataire">Locataire</option>
                                            <option value="parent">Parent</option>
                                            <option value="ami">Ami/Proche</option>
                                            <option value="autre">Autre</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between gap-2">
                                    <button type="submit" class="btn btn-success" id="submit-btn">
                                        <i class="fas fa-save me-2"></i>
                                        Enregistrer le paiement
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
                                        <i class="fas fa-times me-2"></i>
                                        Annuler
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Statut de sauvegarde hors ligne -->
                        <div id="offline-status" class="alert alert-info mt-3" style="display: none;">
                            <i class="fas fa-save me-2"></i>
                            <strong>Sauvegarde locale:</strong> Le paiement sera synchronisé automatiquement lors de la reconnexion.
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts pour la gestion hors ligne -->
<script>
// Vérifier le statut de connexion
function checkConnectionStatus() {
    const isOnline = navigator.onLine;
    const offlineAlert = document.getElementById('offline-alert');
    const submitBtn = document.getElementById('submit-btn');
    const offlineStatus = document.getElementById('offline-status');
    const form = document.getElementById('payment-form');

    if (!isOnline) {
        // Mode hors ligne
        if (offlineAlert) offlineAlert.style.display = 'block';
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Sauvegarder localement';
            submitBtn.className = 'btn btn-warning';
            submitBtn.type = 'button';
            submitBtn.onclick = saveOfflineData;
        }
    } else {
        // Mode en ligne
        if (offlineAlert) offlineAlert.style.display = 'none';
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Enregistrer le paiement';
            submitBtn.className = 'btn btn-success';
            submitBtn.type = 'submit';
            submitBtn.onclick = null;
        }
    }
}

// Sauvegarder les données en mode hors ligne
async function saveOfflineData() {
    const formData = new FormData(document.getElementById('payment-form'));
    const data = {
        sejour_id: formData.get('sejour_id'),
        montant: formData.get('montant'),
        date_paiement: formData.get('date_paiement'),
        mode_paiement: formData.get('mode_paiement'),
        reference_paiement: formData.get('reference_paiement'),
        telephone_paiement: formData.get('telephone_paiement'),
        photo_recu: formData.get('photo_recu')?.name,
        lieu_paiement: formData.get('lieu_paiement'),
        description_paiement: formData.get('description_paiement'),
        emetteur_nom: formData.get('emetteur_nom'),
        emetteur_telephone: formData.get('emetteur_telephone'),
        emetteur_relation: formData.get('emetteur_relation'),
        timestamp: Date.now()
    };

    try {
        // Sauvegarder dans IndexedDB
        const db = await openIndexedDB();
        const transaction = db.transaction(['offlinePayments'], 'readwrite');
        const store = transaction.objectStore('offlinePayments');
        
        await store.add({
            id: 'payment_' + Date.now(),
            type: 'payment',
            data: data,
            timestamp: data.timestamp,
            created_at: new Date().toISOString()
        });

        // Afficher la confirmation
        const offlineStatus = document.getElementById('offline-status');
        offlineStatus.style.display = 'block';
        offlineStatus.className = 'alert alert-success mt-3';
        offlineStatus.innerHTML = '<i class="fas fa-check me-2"></i><strong>Sauvegardé localement:</strong> Le paiement sera synchronisé automatiquement.';

        // Notifier l'utilisateur
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification('Paiement sauvegardé', {
                body: 'Le paiement sera synchronisé lors de la reconnexion',
                icon: '/icons/icon-96x96.png'
            });
        }

        // Rediriger après 2 secondes
        setTimeout(() => {
            window.location.href = '{{ route("client.paiements.index") }}';
        }, 2000);

    } catch (error) {
        console.error('Erreur de sauvegarde locale:', error);
        alert('Erreur lors de la sauvegarde locale. Veuillez réessayer.');
    }
}

// IndexedDB helper
function openIndexedDB() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open('ResidencesAppDB', 1);
        
        request.onerror = () => reject(request.error);
        request.onsuccess = () => resolve(request.result);
        
        request.onupgradeneeded = (event) => {
            const db = event.target.result;
            
            if (!db.objectStoreNames.contains('offlinePayments')) {
                const store = db.createObjectStore('offlinePayments', { keyPath: 'id', autoIncrement: true });
                store.createIndex('type', 'type', { unique: false });
                store.createIndex('timestamp', 'timestamp', { unique: false });
            }
            
            if (!db.objectStoreNames.contains('offlineIncidents')) {
                const incidentStore = db.createObjectStore('offlineIncidents', { keyPath: 'id', autoIncrement: true });
                incidentStore.createIndex('type', 'type', { unique: false });
                incidentStore.createIndex('timestamp', 'timestamp', { unique: false });
            }
        };
    });
}

// Écouter les changements de connexion
window.addEventListener('online', () => {
    console.log('Connexion rétablie');
    checkConnectionStatus();
});

window.addEventListener('offline', () => {
    console.log('Connexion perdue');
    checkConnectionStatus();
});

// Demander la permission de notification
if ('Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission();
}

// Initialisation
document.addEventListener('DOMContentLoaded', () => {
    checkConnectionStatus();
});
</script>
@endsection
