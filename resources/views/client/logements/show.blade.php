@extends('layouts.client')

@section('title', 'Détails du logement - Espace Client')

@section('page-title', 'Détails du logement')

@section('content')
    <div class="container-fluid">
        <!-- Breadcrumb -->
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('client.dashboard') }}" class="text-decoration-none">
                                <i class="fas fa-home me-1"></i>Tableau de bord
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('client.logements.index') }}" class="text-decoration-none">
                                Logements
                            </a>
                        </li>
                        <li class="breadcrumb-item active">{{ $logement->type }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Logement Details -->
        <div class="row">
            <div class="col-lg-8">
                <!-- Images -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-0">
                        @if($logement->photo)
                            <img src="{{ asset('storage/logements/' . $logement->photo) }}" 
                                 class="w-100" alt="{{ $logement->type }}" 
                                 style="height: 400px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" 
                                 style="height: 400px;">
                                <i class="fas fa-home fa-5x text-muted"></i>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Description -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Description
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">
                            {{ $logement->description ?? 'Aucune description disponible pour ce logement.' }}
                        </p>
                    </div>
                </div>

                <!-- Caractéristiques -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>
                            Caractéristiques
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-bed text-primary me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Chambres</small>
                                        <strong>{{ $logement->chambres ?? 'Non spécifié' }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-bath text-primary me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Salles de bain</small>
                                        <strong>{{ $logement->salles_de_bain ?? 'Non spécifié' }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-expand text-primary me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Surface</small>
                                        <strong>{{ $logement->surface ?? 'Non spécifié' }} m²</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-users text-primary me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Capacité</small>
                                        <strong>{{ $logement->capacite ?? 'Non spécifié' }} personnes</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Prix et Disponibilité -->
                <div class="card border-0 shadow-sm mb-4 sticky-top" style="top: 20px;">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <div class="h2 text-primary mb-2">
                                {{ number_format($logement->loyer, 0, ',', ' ') }} FCFA
                            </div>
                            <small class="text-muted">par mois</small>
                            <div class="mt-3">
                                <span class="badge bg-success fs-6">
                                    <i class="fas fa-check-circle me-1"></i>
                                    Disponible
                                </span>
                            </div>
                        </div>

                        <!-- Résidence -->
                        <div class="mb-4">
                            <h6 class="mb-3">
                                <i class="fas fa-building me-2"></i>
                                Résidence
                            </h6>
                            <p class="text-muted mb-2">
                                <strong>{{ $logement->residence->nom ?? 'Non spécifié' }}</strong>
                            </p>
                            <p class="text-muted mb-0">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $logement->residence->adresse ?? 'Adresse non spécifiée' }}
                            </p>
                        </div>

                        <!-- Actions -->
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" disabled>
                                <i class="fas fa-hand-paper me-2"></i>
                                Faire une demande
                            </button>
                            <button class="btn btn-outline-secondary">
                                <i class="fas fa-heart me-2"></i>
                                Ajouter aux favoris
                            </button>
                        </div>

                        <!-- Contact -->
                        <div class="mt-4 p-3 bg-light rounded">
                            <small class="text-muted">
                                <i class="fas fa-phone me-1"></i>
                                Pour plus d'informations : 
                                <strong>+221 33 123 45 67</strong>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
