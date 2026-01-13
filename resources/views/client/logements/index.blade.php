@extends('layouts.client')

@section('title', 'Logements disponibles - Espace Client')

@section('page-title', 'Logements disponibles')

@section('content')
    <div class="container-fluid">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1">Logements disponibles</h4>
                                <p class="text-muted mb-0">
                                    Découvrez nos logements disponibles à la location
                                </p>
                            </div>
                            <div class="text-end">
                                <div class="badge bg-primary fs-6">
                                    <i class="fas fa-home me-1"></i>
                                    {{ $logements->total() }} logements
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <form method="GET" action="{{ route('client.logements.index') }}" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Rechercher</label>
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Rechercher un logement..." 
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Type de logement</label>
                                <select name="type" class="form-select">
                                    <option value="">Tous les types</option>
                                    <option value="studio" {{ request('type') == 'studio' ? 'selected' : '' }}>Studio</option>
                                    <option value="appartement" {{ request('type') == 'appartement' ? 'selected' : '' }}>Appartement</option>
                                    <option value="villa" {{ request('type') == 'villa' ? 'selected' : '' }}>Villa</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Budget maximum</label>
                                <input type="number" name="budget_max" class="form-control" 
                                       placeholder="Budget max" 
                                       value="{{ request('budget_max') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search me-2"></i>
                                        Rechercher
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Logements Grid -->
        <div class="row">
            @if($logements->count() > 0)
                @foreach($logements as $logement)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            @if($logement->photo)
                                <img src="{{ asset('storage/logements/' . $logement->photo) }}" 
                                     class="card-img-top" alt="{{ $logement->type }}" 
                                     style="height: 200px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                     style="height: 200px;">
                                    <i class="fas fa-home fa-3x text-muted"></i>
                                </div>
                            @endif
                            
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-0">{{ $logement->type }}</h5>
                                    <span class="badge bg-success">Disponible</span>
                                </div>
                                
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    {{ $logement->residence->nom ?? 'Non spécifié' }}
                                </p>
                                
                                <div class="mb-3">
                                    <span class="h5 text-primary">{{ number_format($logement->loyer, 0, ',', ' ') }} FCFA</span>
                                    <span class="text-muted">/mois</span>
                                </div>
                                
                                <div class="row small text-muted mb-3">
                                    <div class="col-4">
                                        <i class="fas fa-bed me-1"></i>
                                        {{ $logement->chambres ?? 'N/A' }} chambres
                                    </div>
                                    <div class="col-4">
                                        <i class="fas fa-expand me-1"></i>
                                        {{ $logement->surface ?? 'N/A' }} m²
                                    </div>
                                    <div class="col-4">
                                        <i class="fas fa-users me-1"></i>
                                        {{ $logement->capacite ?? 'N/A' }} pers.
                                    </div>
                                </div>
                                
                                <div class="mt-auto">
                                    <a href="{{ route('client.logements.show', $logement->id) }}" 
                                       class="btn btn-outline-primary w-100">
                                        <i class="fas fa-eye me-2"></i>
                                        Voir les détails
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-home fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Aucun logement trouvé</h4>
                        <p class="text-muted">
                            Aucun logement ne correspond à vos critères de recherche.
                        </p>
                        <a href="{{ route('client.logements.index') }}" class="btn btn-primary">
                            <i class="fas fa-redo me-2"></i>
                            Réinitialiser la recherche
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if($logements->hasPages())
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        {{ $logements->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
