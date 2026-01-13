@extends('layouts.app')

@section('title', 'Réservation - ' . $logement->reference)

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="bg-light py-3">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Accueil</a></li>
            <li class="breadcrumb-item"><a href="{{ route('public.catalogue') }}">Catalogue</a></li>
            <li class="breadcrumb-item"><a href="{{ route('public.logement.show', $logement->id) }}">{{ $logement->reference }}</a></li>
            <li class="breadcrumb-item active">Réservation</li>
        </ol>
    </div>
</nav>

<!-- Formulaire de réservation -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Informations du logement -->
            <div class="col-lg-5">
                <div class="card shadow-sm sticky-top" style="top: 20px;">
                    <div class="position-relative">
                        <img src="{{ asset('images/logement-placeholder.jpg') }}" 
                             alt="{{ $logement->reference }}" 
                             class="card-img-top"
                             style="height: 200px; object-fit: cover;"
                             onerror="this.src='https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'">
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-success">Disponible</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $logement->reference }}</h5>
                        <p class="text-muted small mb-3">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            {{ $logement->residence->name ?? 'Résidence' }}
                        </p>
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted">Surface</small>
                                <p class="mb-0 fw-semibold">{{ $logement->surface }} m²</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Pièces</small>
                                <p class="mb-0 fw-semibold">{{ $logement->nombre_pieces }} pièces</p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <h4 class="text-primary fw-bold">
                                {{ number_format($logement->prix_mois, 0, ',', ' ') }} FCFA
                                <small class="text-muted">/mois</small>
                            </h4>
                            <p class="text-muted small mb-0">
                                {{ number_format($logement->prix_mois / 30, 0, ',', ' ') }} FCFA /jour
                            </p>
                        </div>

                        <div class="alert alert-info small">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Services inclus:</strong><br>
                            • WiFi haut débit<br>
                            • Entretien des espaces communs<br>
                            • Sécurité 24/7<br>
                            • Eau et électricité
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formulaire -->
            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-plus me-2"></i>
                            Formulaire de Réservation
                        </h5>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('public.reservation.submit', $logement->id) }}" id="reservation-form">
                            @csrf
                            
                            <!-- Informations personnelles -->
                            <div class="mb-4">
                                <h6 class="mb-3">
                                    <i class="fas fa-user me-2"></i>
                                    Informations Personnelles
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nom *</label>
                                        <input type="text" name="nom" class="form-control" 
                                               value="{{ old('nom') }}" required>
                                        @error('nom')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Prénom *</label>
                                        <input type="text" name="prenom" class="form-control" 
                                               value="{{ old('prenom') }}" required>
                                        @error('prenom')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email *</label>
                                        <input type="email" name="email" class="form-control" 
                                               value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Téléphone *</label>
                                        <input type="tel" name="telephone" class="form-control" 
                                               value="{{ old('telephone') }}" required>
                                        @error('telephone')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Dates de séjour -->
                            <div class="mb-4">
                                <h6 class="mb-3">
                                    <i class="fas fa-calendar me-2"></i>
                                    Dates de Séjour
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Date d'arrivée *</label>
                                        <input type="date" name="date_entree" class="form-control" 
                                               value="{{ old('date_entree') }}" 
                                               min="{{ now()->format('Y-m-d') }}" required
                                               onchange="updateDateSortie()">
                                        @error('date_entree')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Date de départ *</label>
                                        <input type="date" name="date_sortie" class="form-control" 
                                               value="{{ old('date_sortie') }}" 
                                               min="{{ old('date_entree') ?? now()->format('Y-m-d') }}" required>
                                        @error('date_sortie')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div id="disponibilite-check" class="mt-2"></div>
                            </div>

                            <!-- Nombre de personnes -->
                            <div class="mb-4">
                                <h6 class="mb-3">
                                    <i class="fas fa-users me-2"></i>
                                    Nombre de Personnes
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Nombre de personnes *</label>
                                        <select name="nombre_personnes" class="form-select" required>
                                            @for($i = 1; $i <= $logement->capacite ?? 6; $i++)
                                                <option value="{{ $i }}" {{ old('nombre_personnes') == $i ? 'selected' : '' }}>
                                                    {{ $i }} {{ $i == 1 ? 'personne' : 'personnes' }}
                                                </option>
                                            @endfor
                                        </select>
                                        @error('nombre_personnes')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Capacité maximale: {{ $logement->capacite ?? 6 }} personnes</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Message optionnel -->
                            <div class="mb-4">
                                <h6 class="mb-3">
                                    <i class="fas fa-comment me-2"></i>
                                    Message (Optionnel)
                                </h6>
                                <textarea name="message" class="form-control" rows="4" 
                                          placeholder="Précisez vos besoins ou questions...">{{ old('message') }}</textarea>
                                <small class="text-muted">{{ 250 - strlen(old('message') ?? '') }} caractères restants</small>
                            </div>

                            <!-- Conditions -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="accepte_conditions" 
                                           id="accepte_conditions" required>
                                    <label class="form-check-label" for="accepte_conditions">
                                        J'accepte les <a href="#" onclick="showConditions()">conditions générales de location</a> *
                                    </label>
                                </div>
                                @error('accepte_conditions')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Boutons -->
                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-primary btn-lg flex-fill" id="submit-btn">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    Envoyer la demande
                                </button>
                                <a href="{{ route('public.logement.show', $logement->id) }}" 
                                   class="btn btn-outline-secondary btn-lg">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Retour
                                </a>
                            </div>

                            <!-- Informations de sécurité -->
                            <div class="mt-4 p-3 bg-light rounded">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-shield-alt me-2"></i>
                                    Sécurité de votre réservation
                                </h6>
                                <ul class="small text-muted mb-0">
                                    <li>Vos données sont cryptées et sécurisées</li>
                                    <li>Paiement sécurisé via notre plateforme</li>
                                    <li>Confirmation immédiate de votre demande</li>
                                    <li>Support client 24/7 disponible</li>
                                </ul>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal conditions -->
<div class="modal fade" id="conditionsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Conditions Générales de Location</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6>1. Durée du séjour</h6>
                <p>La durée minimale de location est de 1 mois. La durée maximale est de 12 mois renouvelables.</p>
                
                <h6>2. Paiement</h6>
                <p>Le loyer est payable mensuellement à l'avance. Un dépôt de garantie équivalent à un mois de loyer est exigé à la signature du contrat.</p>
                
                <h6>3. Utilisation des lieux</h6>
                <p>Le logement doit être utilisé à titre d'habitation principale. Toute activité commerciale est interdite.</p>
                
                <h6>4. Entretien</h6>
                <p>Le locataire s'engage à maintenir le logement en bon état. Les réparations locatives sont à la charge du locataire.</p>
                
                <h6>5. Résiliation</h6>
                <p>Un préavis de 1 mois est requis pour la résiliation du bail. Le dépôt de garantie sera restitué après état des lieux.</p>
                
                <h6>6. Sous-location</h6>
                <p>La sous-location est formellement interdite sans accord écrit du propriétaire.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" onclick="acceptConditions()">
                    J'accepte les conditions
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.sticky-top {
    z-index: 100;
}

.form-control:focus, .form-select:focus {
    border-color: #1a56db;
    box-shadow: 0 0 0 0.2rem rgba(26, 86, 219, 0.25);
}

.btn-primary {
    background-color: #1a56db;
    border-color: #1a56db;
}

.btn-primary:hover {
    background-color: #1e40af;
    border-color: #1e40af;
}

@media (max-width: 768px) {
    .sticky-top {
        position: relative !important;
    }
}
</style>

<script>
function updateDateSortie() {
    const dateEntree = document.querySelector('input[name="date_entree"]');
    const dateSortie = document.querySelector('input[name="date_sortie"]');
    
    dateSortie.min = dateEntree.value;
    
    if (dateSortie.value && dateSortie.value <= dateEntree.value) {
        const nextDay = new Date(dateEntree.value);
        nextDay.setDate(nextDay.getDate() + 1);
        dateSortie.value = nextDay.toISOString().split('T')[0];
    }
    
    checkDisponibilites();
}

function checkDisponibilites() {
    const dateEntree = document.querySelector('input[name="date_entree"]').value;
    const dateSortie = document.querySelector('input[name="date_sortie"]').value;
    const checkDiv = document.getElementById('disponibilite-check');
    
    if (!dateEntree || !dateSortie) {
        checkDiv.innerHTML = '';
        return;
    }
    
    checkDiv.innerHTML = '<div class="spinner-border spinner-border-sm me-2"></div>Vérification des disponibilités...';
    
    fetch(`/api/check-disponibilites?logement_id={{ $logement->id }}&date_debut=${dateEntree}&date_fin=${dateSortie}`)
        .then(response => response.json())
        .then(data => {
            if (data.disponible) {
                checkDiv.innerHTML = '<div class="alert alert-success small mb-0"><i class="fas fa-check-circle me-2"></i>Disponible pour ces dates</div>';
            } else {
                checkDiv.innerHTML = '<div class="alert alert-warning small mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Indisponible pour ces dates</div>';
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            checkDiv.innerHTML = '<div class="alert alert-danger small mb-0"><i class="fas fa-times-circle me-2"></i>Erreur de vérification</div>';
        });
}

function showConditions() {
    const modal = new bootstrap.Modal(document.getElementById('conditionsModal'));
    modal.show();
}

function acceptConditions() {
    document.getElementById('accepte_conditions').checked = true;
    const modal = bootstrap.Modal.getInstance(document.getElementById('conditionsModal'));
    modal.hide();
}

// Compteur de caractères pour le message
document.addEventListener('DOMContentLoaded', function() {
    const messageTextarea = document.querySelector('textarea[name="message"]');
    if (messageTextarea) {
        messageTextarea.addEventListener('input', function() {
            const remaining = 250 - this.value.length;
            const counter = this.parentElement.querySelector('small');
            counter.textContent = remaining + ' caractères restants';
            
            if (remaining < 0) {
                this.value = this.value.substring(0, 250);
                counter.textContent = '0 caractères restants';
            }
        });
    }
});

// Vérifier les disponibilités au chargement si les dates sont pré-remplies
document.addEventListener('DOMContentLoaded', function() {
    const dateEntree = document.querySelector('input[name="date_entree"]').value;
    const dateSortie = document.querySelector('input[name="date_sortie"]').value;
    
    if (dateEntree && dateSortie) {
        checkDisponibilites();
    }
});
</script>
@endsection
