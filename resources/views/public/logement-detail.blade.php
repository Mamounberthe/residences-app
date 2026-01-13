@extends('layouts.app')

@section('title', $logement->reference . ' - GestResa')

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="bg-light py-3">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Accueil</a></li>
            <li class="breadcrumb-item"><a href="{{ route('public.catalogue') }}">Catalogue</a></li>
            <li class="breadcrumb-item active">{{ $logement->reference }}</li>
        </ol>
    </div>
</nav>

<!-- Détails du logement -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Galerie photos -->
            <div class="col-lg-8">
                <div class="row g-2">
                    <div class="col-12">
                        <div class="position-relative">
                            <img id="main-image" 
                                 src="{{ asset('images/logement-placeholder.jpg') }}" 
                                 alt="{{ $logement->reference }}" 
                                 class="img-fluid rounded main-image"
                                 onerror="this.src='https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'">
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge bg-success">Disponible</span>
                            </div>
                        </div>
                    </div>
                    <!-- Galerie temporairement désactivée -->
                    @if(false)
                        <!-- Section à implémenter plus tard avec un système de photos -->
                    @endif
                </div>
            </div>

            <!-- Informations principales -->
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-3">{{ $logement->reference }}</h2>
                        
                        <div class="mb-3">
                            <p class="text-muted mb-1">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                {{ $logement->residence->name ?? 'Résidence' }}
                            </p>
                            <p class="text-muted small">
                                {{ $logement->residence->address ?? '' }}, {{ $logement->residence->city ?? '' }}
                            </p>
                        </div>

                        <div class="row mb-4">
                            <div class="col-6">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="fas fa-expand text-primary fa-2x mb-2"></i>
                                    <p class="mb-0 fw-bold">{{ $logement->surface }} m²</p>
                                    <small class="text-muted">Surface</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="fas fa-bed text-success fa-2x mb-2"></i>
                                    <p class="mb-0 fw-bold">{{ $logement->nombre_pieces }}</p>
                                    <small class="text-muted">Pièces</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h4 class="text-primary fw-bold">
                                {{ number_format($logement->prix_mois, 0, ',', ' ') }} FCFA
                                <small class="text-muted">/mois</small>
                            </h4>
                            <p class="text-muted small">
                                {{ number_format($logement->prix_mois / 30, 0, ',', ' ') }} FCFA /jour
                            </p>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('public.reservation.form', $logement->id) }}" 
                               class="btn btn-primary btn-lg">
                                <i class="fas fa-calendar me-2"></i>
                                Réserver maintenant
                            </a>
                            <button class="btn btn-outline-secondary" onclick="checkDisponibilites()">
                                <i class="fas fa-calendar-check me-2"></i>
                                Vérifier les disponibilités
                            </button>
                        </div>

                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                Réservation sécurisée et sans frais
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description et équipements -->
        <div class="row mt-5">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Description
                        </h5>
                    </div>
                    <div class="card-body">
                        <p>{{ $logement->description ?? 'Logement meublé de qualité situé dans une résidence moderne et sécurisée.' }}</p>
                        
                        <!-- Équipements par défaut -->
                        <h6 class="mt-4 mb-3">Équipements inclus</h6>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                WiFi gratuit
                            </div>
                            <div class="col-md-6 mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Climatisation
                            </div>
                            <div class="col-md-6 mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Cuisine équipée
                            </div>
                            <div class="col-md-6 mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Téléviseur
                            </div>
                            <div class="col-md-6 mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Lave-linge
                            </div>
                            <div class="col-md-6 mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Réfrigérateur
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informations sur la résidence -->
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-building me-2"></i>
                            La Résidence
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>{{ $logement->residence->name ?? 'Résidence Moderne' }}</h6>
                                <p class="text-muted">
                                    {{ $logement->residence->address ?? '' }}<br>
                                    {{ $logement->residence->city ?? '' }}, {{ $logement->residence->country ?? '' }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-wifi text-primary me-2"></i>
                                    <span>WiFi gratuit</span>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-shield-alt text-success me-2"></i>
                                    <span>Sécurité 24/7</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-car text-info me-2"></i>
                                    <span>Parking disponible</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Disponibilités -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-alt me-2"></i>
                            Disponibilités
                        </h5>
                    </div>
                    <div class="card-body">
                        <div id="disponibilites-container">
                            <div class="text-center py-3">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact rapide -->
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-phone me-2"></i>
                            Contact Rapide
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="tel:{{ config('app.phone', '+221338000000') }}" class="btn btn-outline-primary">
                                <i class="fas fa-phone me-2"></i>
                                Appeler
                            </a>
                            <a href="mailto:{{ config('app.contact_email', 'contact@gestresa.com') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-envelope me-2"></i>
                                Envoyer un email
                            </a>
                            <button class="btn btn-outline-success" onclick="openWhatsApp()">
                                <i class="fab fa-whatsapp me-2"></i>
                                WhatsApp
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Logements similaires -->
        @if($logementsSimilaires->count() > 0)
            <div class="row mt-5">
                <div class="col-12">
                    <h3 class="mb-4">Logements Similaires</h3>
                    <div class="row g-4">
                        @foreach($logementsSimilaires as $similaire)
                            <div class="col-lg-3 col-md-6">
                                <div class="card h-100 shadow-sm">
                                    <img src="{{ asset('images/logement-placeholder.jpg') }}" 
                                         alt="{{ $similaire->reference }}" 
                                         class="card-img-top"
                                         style="height: 150px; object-fit: cover;"
                                         onerror="this.src='https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80'">
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $similaire->reference }}</h6>
                                        <p class="text-muted small">{{ $similaire->surface }} m² • {{ $similaire->nombre_pieces }} pièces</p>
                                        <p class="text-primary fw-bold mb-2">
                                            {{ number_format($similaire->prix_mois, 0, ',', ' ') }} FCFA/mois
                                        </p>
                                        <a href="{{ route('public.logement.show', $similaire->id) }}" 
                                           class="btn btn-sm btn-outline-primary w-100">
                                            Voir détails
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Modal de disponibilités -->
<div class="modal fade" id="disponibilitesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-calendar-check me-2"></i>
                    Disponibilités - {{ $logement->reference }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="disponibilites-detail">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <a href="{{ route('public.reservation.form', $logement->id) }}" class="btn btn-primary">
                    <i class="fas fa-calendar me-2"></i>
                    Réserver
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.main-image {
    height: 400px;
    object-fit: cover;
}

.thumbnail-image {
    height: 80px;
    object-fit: cover;
    transition: opacity 0.3s ease;
}

.thumbnail-image:hover {
    opacity: 0.8;
}

.cursor-pointer {
    cursor: pointer;
}

.disponibilite-calendar {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 5px;
}

.disponibilite-day {
    padding: 8px;
    text-align: center;
    border-radius: 4px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.disponibilite-day.available {
    background: #d4edda;
    color: #155724;
}

.disponibilite-day.unavailable {
    background: #f8d7da;
    color: #721c24;
    cursor: not-allowed;
}

.disponibilite-day.today {
    border: 2px solid #007bff;
    font-weight: bold;
}

@media (max-width: 768px) {
    .main-image {
        height: 250px;
    }
}
</style>

<script>
function changeMainImage(src) {
    const mainImage = document.getElementById('main-image');
    mainImage.src = src;
}

function checkDisponibilites() {
    const modal = new bootstrap.Modal(document.getElementById('disponibilitesModal'));
    modal.show();
    loadDisponibilites();
}

function loadDisponibilites() {
    fetch(`/api/check-disponibilites?logement_id={{ $logement->id }}&date_debut={{ now()->format('Y-m-d') }}&date_fin={{ now()->copy()->addDays(30)->format('Y-m-d') }}`)
        .then(response => response.json())
        .then(data => {
            updateDisponibilitesUI(data);
        })
        .catch(error => {
            console.error('Erreur:', error);
            document.getElementById('disponibilites-detail').innerHTML = 
                '<div class="alert alert-danger">Erreur lors du chargement des disponibilités</div>';
        });
}

function updateDisponibilitesUI(data) {
    const container = document.getElementById('disponibilites-container');
    const detailContainer = document.getElementById('disponibilites-detail');
    
    if (data.disponible) {
        container.innerHTML = `
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                Disponible pour les dates sélectionnées
            </div>
        `;
        
        detailContainer.innerHTML = `
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                Ce logement est disponible pour la période demandée.
            </div>
        `;
    } else {
        container.innerHTML = `
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Indisponible pour certaines dates
            </div>
        `;
        
        detailContainer.innerHTML = `
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Ce logement n'est pas disponible pour toutes les dates demandées.
            </div>
        `;
    }
}

function openWhatsApp() {
    const message = encodeURIComponent(`Bonjour, je suis intéressé par le logement {{ $logement->reference }}`);
    window.open(`https://wa.me/{{ config('app.whatsapp_number', '221770000000') }}?text=${message}`, '_blank');
}

// Charger les disponibilités au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    loadDisponibilites();
});
</script>
@endsection
