@extends('layouts.client')

@section('title', 'Mon logement - Espace Client')

@section('page-title', 'Mon logement')

@section('content')
    <div class="container-fluid">
        @if($currentLogement)
            <!-- Header Information -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h4 class="mb-1">Mon logement actuel</h4>
                                    <p class="text-muted mb-0">
                                        Vous êtes actuellement locataire de ce logement
                                    </p>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-success fs-6">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Contrat actif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Logement Details -->
            <div class="row">
                <div class="col-lg-8">
                    <!-- Image -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-0">
                            @if($currentLogement->photo)
                                <img src="{{ asset('storage/logements/' . $currentLogement->photo) }}" 
                                     class="w-100" alt="{{ $currentLogement->type }}" 
                                     style="height: 400px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" 
                                     style="height: 400px;">
                                    <i class="fas fa-home fa-5x text-muted"></i>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Contract Information -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0">
                            <h5 class="mb-0">
                                <i class="fas fa-file-contract me-2"></i>
                                Informations du contrat
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($activeContract)
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <small class="text-muted d-block">Référence du contrat</small>
                                        <strong>{{ $activeContract->reference ?? 'Non spécifié' }}</strong>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <small class="text-muted d-block">Date de début</small>
                                        <strong>{{ $activeContract->date_debut ? $activeContract->date_debut->format('d/m/Y') : 'Non spécifiée' }}</strong>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <small class="text-muted d-block">Date de fin</small>
                                        <strong>{{ $activeContract->date_fin ? $activeContract->date_fin->format('d/m/Y') : 'Non spécifiée' }}</strong>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <small class="text-muted d-block">Loyer mensuel</small>
                                        <strong class="text-primary">{{ number_format($activeContract->loyer, 0, ',', ' ') }} FCFA</strong>
                                    </div>
                                </div>
                            @else
                                <p class="text-muted">Aucun contrat actif trouvé pour ce logement.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Caractéristiques -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0">
                            <h5 class="mb-0">
                                <i class="fas fa-list me-2"></i>
                                Caractéristiques du logement
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-bed text-primary me-3"></i>
                                        <div>
                                            <small class="text-muted d-block">Chambres</small>
                                            <strong>{{ $currentLogement->chambres ?? 'Non spécifié' }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-bath text-primary me-3"></i>
                                        <div>
                                            <small class="text-muted d-block">Salles de bain</small>
                                            <strong>{{ $currentLogement->salles_de_bain ?? 'Non spécifié' }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-expand text-primary me-3"></i>
                                        <div>
                                            <small class="text-muted d-block">Surface</small>
                                            <strong>{{ $currentLogement->surface ?? 'Non spécifié' }} m²</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-users text-primary me-3"></i>
                                        <div>
                                            <small class="text-muted d-block">Capacité</small>
                                            <strong>{{ $currentLogement->capacite ?? 'Non spécifié' }} personnes</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Quick Actions -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0">
                            <h5 class="mb-0">
                                <i class="fas fa-bolt me-2"></i>
                                Actions rapides
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('client.contrats.index') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-file-contract me-2"></i>
                                    Voir mes contrats
                                </a>
                                <a href="{{ route('client.paiements.index') }}" class="btn btn-outline-success">
                                    <i class="fas fa-credit-card me-2"></i>
                                    Payer le loyer
                                </a>
                                <a href="{{ route('client.incidents.create') }}" class="btn btn-outline-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Signaler un incident
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Residence Information -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0">
                            <h5 class="mb-0">
                                <i class="fas fa-building me-2"></i>
                                Résidence
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-2">
                                <strong>{{ $currentLogement->residence->nom ?? 'Non spécifié' }}</strong>
                            </p>
                            <p class="text-muted mb-0">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $currentLogement->residence->adresse ?? 'Adresse non spécifiée' }}
                            </p>
                        </div>
                    </div>

                    <!-- Contact -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0">
                            <h5 class="mb-0">
                                <i class="fas fa-phone me-2"></i>
                                Contact d'urgence
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="tel:+221331234567" class="btn btn-outline-danger">
                                    <i class="fas fa-phone me-2"></i>
                                    +221 33 123 45 67
                                </a>
                                <a href="mailto:gestion@residence.sn" class="btn btn-outline-info">
                                    <i class="fas fa-envelope me-2"></i>
                                    gestion@residence.sn
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- No Current Logement -->
            <div class="row">
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-home fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Vous n'avez pas de logement actuel</h4>
                        <p class="text-muted mb-4">
                            Vous n'avez actuellement aucun contrat de location actif.
                        </p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('client.logements.index') }}" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>
                                Chercher un logement
                            </a>
                            <a href="{{ route('client.contrats.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-file-contract me-2"></i>
                                Voir mes contrats
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
