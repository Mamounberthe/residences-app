@extends('layouts.app')

@section('title', 'Signaler un Incident')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('client.incidents.index') }}">Mes Demandes</a></li>
<li class="breadcrumb-item active">Signaler un Incident</li>
@endsection

@section('page-title', 'Signaler un Incident')
@section('page-subtitle', 'Déclarez un problème pour une résolution rapide')

@section('content')
<div class="container-fluid">
    <!-- Alertes de mode hors ligne -->
    <div id="offline-alert" class="alert alert-warning alert-dismissible fade show" style="display: none;">
        <i class="fas fa-wifi me-2"></i>
        <strong>Mode Hors Ligne:</strong> Votre demande sera sauvegardée localement et synchronisée dès le retour d'Internet.
        <button type="button" class="btn-close" data-bs-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            <div class="card shadow">
                <div class="card-header border-left-danger">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Signaler un Incident
                    </h5>
                </div>
                <div class="card-body">
                    <form id="incident-form" method="POST" action="{{ route('client.incidents.store') }}">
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

                        <!-- Détails de l'incident -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <label class="form-label">Titre de l'incident *</label>
                                <input type="text" name="titre" class="form-control" 
                                       placeholder="Ex: Fuite d'eau, Panne électricité" 
                                       value="{{ old('titre') }}" required>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-12">
                                <label class="form-label">Description détaillée *</label>
                                <textarea name="description" class="form-control" rows="4" 
                                          placeholder="Décrivez précisément le problème rencontré..." 
                                          required>{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <!-- Type et urgence -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Type d'incident *</label>
                                <select name="type" class="form-select" required>
                                    <option value="">Sélectionner...</option>
                                    <option value="plomberie">Plomberie</option>
                                    <option value="electricite">Électricité</option>
                                    <option value="climatisation">Climatisation</option>
                                    <option value="meubles">Meubles</option>
                                    <option value="portes/fenêtres">Portes/Fenêtres</option>
                                    <option value="internet">Internet/TV</option>
                                    <option value="nettoyage">Nettoyage</option>
                                    <option value="securite">Sécurité</option>
                                    <option value="autre">Autre</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Niveau d'urgence *</label>
                                <select name="urgence" class="form-select" required>
                                    <option value="">Sélectionner...</option>
                                    <option value="low">Faible - Pas urgent</option>
                                    <option value="medium">Moyen - À traiter dans 24h</option>
                                    <option value="high">Élevé - Urgent (moins de 4h)</option>
                                    <option value="critical">Critique - Danger immédiat</option>
                                </select>
                            </div>
                        </div>

                        <!-- Date et lieu -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Date de l'incident *</label>
                                <input type="datetime-local" name="date_incident" class="form-control" 
                                       value="{{ old('date_incident') ?? date('Y-m-d\TH:i') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Lieu précis</label>
                                <input type="text" name="lieu" class="form-control" 
                                       placeholder="Ex: Chambre principale, Salle de bain..." 
                                       value="{{ old('lieu') }}">
                            </div>
                        </div>

                        <!-- Photos et preuves -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <label class="form-label">Photos et preuves</label>
                                <div class="border rounded p-3 bg-light">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label small">Photo 1</label>
                                                <input type="file" name="photos[]" class="form-control" 
                                                       accept="image/*" capture="camera">
                                                <small class="text-muted">Prendre une photo</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label small">Photo 2</label>
                                                <input type="file" name="photos[]" class="form-control" 
                                                       accept="image/*">
                                                <small class="text-muted">Optionnel</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label small">Photo 3</label>
                                                <input type="file" name="photos[]" class="form-control" 
                                                       accept="image/*">
                                                <small class="text-muted">Optionnel</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <label class="form-label small">Description des photos</label>
                                            <textarea name="description_photos" class="form-control" rows="2" 
                                                      placeholder="Décrivez ce que montrent les photos...">{{ old('description_photos') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact et disponibilité -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Téléphone de contact</label>
                                <input type="tel" name="telephone_contact" class="form-control" 
                                       placeholder="+221 XX XX XX XX" 
                                       value="{{ old('telephone_contact') ?? auth()->user()->client->telephone }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Disponibilité pour intervention</label>
                                <select name="disponibilite" class="form-select">
                                    <option value="">Sélectionner...</option>
                                    <option value="matin">Matin (8h-12h)</option>
                                    <option value="apres-midi">Après-midi (12h-17h)</option>
                                    <option value="soir">Soir (17h-20h)</option>
                                    <option value="nuit">Nuit (20h-8h)</option>
                                    <option value="weekend">Weekend</option>
                                    <option value="toujours">Toujours disponible</option>
                                </select>
                            </div>
                        </div>

                        <!-- Notes supplémentaires -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <label class="form-label">Notes supplémentaires</label>
                                <textarea name="notes" class="form-control" rows="3" 
                                          placeholder="Informations supplémentaires pour l'équipe de maintenance...">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between gap-2">
                                    <button type="submit" class="btn btn-danger" id="submit-btn">
                                        <i class="fas fa-paper-plane me-2"></i>
                                        Envoyer la demande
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
                            <strong>Sauvegarde locale:</strong> L'incident sera synchronisé automatiquement lors de la reconnexion.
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
    const form = document.getElementById('incident-form');

    if (!isOnline) {
        // Mode hors ligne
        if (offlineAlert) offlineAlert.style.display = 'block';
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Sauvegarder localement';
            submitBtn.className = 'btn btn-warning';
            submitBtn.type = 'button';
            submitBtn.onclick = saveOfflineIncident;
        }
    } else {
        // Mode en ligne
        if (offlineAlert) offlineAlert.style.display = 'none';
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Envoyer la demande';
            submitBtn.className = 'btn btn-danger';
            submitBtn.type = 'submit';
            submitBtn.onclick = null;
        }
    }
}

// Sauvegarder l'incident en mode hors ligne
async function saveOfflineIncident() {
    const formData = new FormData(document.getElementById('incident-form'));
    const data = {
        sejour_id: formData.get('sejour_id'),
        titre: formData.get('titre'),
        description: formData.get('description'),
        type: formData.get('type'),
        urgence: formData.get('urgence'),
        date_incident: formData.get('date_incident'),
        lieu: formData.get('lieu'),
        telephone_contact: formData.get('telephone_contact'),
        disponibilite: formData.get('disponibilite'),
        notes: formData.get('notes'),
        photos: [], // À implémenter avec FileReader pour les images
        description_photos: formData.get('description_photos'),
        timestamp: Date.now()
    };

    try {
        // Sauvegarder dans IndexedDB
        const db = await openIndexedDB();
        const transaction = db.transaction(['offlineIncidents'], 'readwrite');
        const store = transaction.objectStore('offlineIncidents');
        
        await store.add({
            id: 'incident_' + Date.now(),
            type: 'incident',
            data: data,
            timestamp: data.timestamp,
            created_at: new Date().toISOString()
        });

        // Afficher la confirmation
        const offlineStatus = document.getElementById('offline-status');
        offlineStatus.style.display = 'block';
        offlineStatus.className = 'alert alert-success mt-3';
        offlineStatus.innerHTML = '<i class="fas fa-check me-2"></i><strong>Sauvegardé localement:</strong> L\'incident sera synchronisé automatiquement.';

        // Notifier l'utilisateur
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification('Incident sauvegardé', {
                body: 'L\'incident sera synchronisé lors de la reconnexion',
                icon: '/icons/icon-96x96.png'
            });
        }

        // Rediriger après 2 secondes
        setTimeout(() => {
            window.location.href = '{{ route('client.incidents.index') }}';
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
            
            if (!db.objectStoreNames.contains('offlineIncidents')) {
                const store = db.createObjectStore('offlineIncidents', { keyPath: 'id', autoIncrement: true });
                store.createIndex('type', 'type', { unique: false });
                store.createIndex('timestamp', 'timestamp', { unique: false });
            }
            
            if (!db.objectStoreNames.contains('offlinePayments')) {
                const paymentStore = db.createObjectStore('offlinePayments', { keyPath: 'id', autoIncrement: true });
                paymentStore.createIndex('type', 'type', { unique: false });
                paymentStore.createIndex('timestamp', 'timestamp', { unique: false });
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
