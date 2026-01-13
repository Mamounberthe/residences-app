@extends('layouts.app')

@section('title', 'Catalogue des Logements - GestResa')

@section('content')
<!-- Header Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="fw-bold mb-3">Catalogue des Logements</h1>
                <p class="text-muted">
                    Découvrez notre sélection de logements meublés de qualité. 
                    {{ $logements->total() }} logements disponibles.
                </p>
            </div>
            <div class="col-lg-4">
                <div class="d-flex gap-2 justify-content-lg-end">
                    <button class="btn btn-outline-secondary" onclick="toggleFilters()">
                        <i class="fas fa-filter me-2"></i>
                        Filtres
                    </button>
                    <div class="dropdown">
                        <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-sort me-2"></i>
                            Trier
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?sort=created_at&order=desc">Récents</a></li>
                            <li><a class="dropdown-item" href="?sort=prix_mois&order=asc">Prix croissant</a></li>
                            <li><a class="dropdown-item" href="?sort=prix_mois&order=desc">Prix décroissant</a></li>
                            <li><a class="dropdown-item" href="?sort=surface&order=desc">Surface</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filtres -->
<section id="filters-section" class="py-4 bg-white border-bottom" style="display: none;">
    <div class="container">
        <form method="GET" action="{{ route('public.catalogue') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Résidence</label>
                    <select name="residence_id" class="form-select">
                        <option value="">Toutes les résidences</option>
                        @foreach($residences as $residence)
                            <option value="{{ $residence->id }}" {{ request('residence_id') == $residence->id ? 'selected' : '' }}>
                                {{ $residence->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Type de logement</label>
                    <select name="type" class="form-select">
                        <option value="">Tous les types</option>
                        @foreach($types as $type)
                            <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                {{ ucfirst($type) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Prix min (FCFA)</label>
                    <input type="number" name="prix_min" class="form-control" 
                           value="{{ request('prix_min') }}" 
                           min="{{ $prixRange['min'] ?? 0 }}" 
                           max="{{ $prixRange['max'] ?? 999999 }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Prix max (FCFA)</label>
                    <input type="number" name="prix_max" class="form-control" 
                           value="{{ request('prix_max') }}" 
                           min="{{ $prixRange['min'] ?? 0 }}" 
                           max="{{ $prixRange['max'] ?? 999999 }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Pièces</label>
                    <select name="nombre_pieces" class="form-select">
                        <option value="">Indifférent</option>
                        <option value="1" {{ request('nombre_pieces') == 1 ? 'selected' : '' }}>1 pièce</option>
                        <option value="2" {{ request('nombre_pieces') == 2 ? 'selected' : '' }}>2 pièces</option>
                        <option value="3" {{ request('nombre_pieces') == 3 ? 'selected' : '' }}>3 pièces</option>
                        <option value="4" {{ request('nombre_pieces') == 4 ? 'selected' : '' }}>4 pièces+</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Surface min (m²)</label>
                    <input type="number" name="surface_min" class="form-control" 
                           value="{{ request('surface_min') }}" 
                           min="{{ $surfaceRange['min'] ?? 0 }}" 
                           max="{{ $surfaceRange['max'] ?? 999 }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Surface max (m²)</label>
                    <input type="number" name="surface_max" class="form-control" 
                           value="{{ request('surface_max') }}" 
                           min="{{ $surfaceRange['min'] ?? 0 }}" 
                           max="{{ $surfaceRange['max'] ?? 999 }}">
                </div>
                <div class="col-md-8">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>
                            Appliquer les filtres
                        </button>
                        <a href="{{ route('public.catalogue') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>
                            Réinitialiser
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Résultats -->
<section class="py-5">
    <div class="container">
        @if($logements->count() > 0)
            <div class="row g-4">
                @foreach($logements as $logement)
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 shadow-sm logement-card">
                            <div class="position-relative">
                                <img src="{{ asset('images/logement-placeholder.jpg') }}" 
                                     alt="{{ $logement->reference }}" 
                                     class="card-img-top logement-image"
                                     onerror="this.src='https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'">
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge bg-success">Disponible</span>
                                </div>
                                <div class="position-absolute top-0 end-0 m-2">
                                    <button class="btn btn-sm btn-light" onclick="toggleFavorite({{ $logement->id }})">
                                        <i class="far fa-heart text-danger"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-0">{{ $logement->reference }}</h5>
                                    <span class="badge bg-light text-dark">{{ $logement->type ?? 'Logement' }}</span>
                                </div>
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

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-primary fw-bold fs-5">
                                        {{ number_format($logement->prix_mois, 0, ',', ' ') }} FCFA
                                        <small class="text-muted">/mois</small>
                                    </span>
                                </div>

                                <div class="d-flex gap-2">
                                    <a href="{{ route('public.logement.show', $logement->id) }}" 
                                       class="btn btn-primary flex-fill">
                                        <i class="fas fa-eye me-2"></i>
                                        Détails
                                    </a>
                                    <a href="{{ route('public.reservation.form', $logement->id) }}" 
                                       class="btn btn-outline-primary">
                                        <i class="fas fa-calendar me-2"></i>
                                        Réserver
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                {{ $logements->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">Aucun logement trouvé</h4>
                <p class="text-muted">
                    Essayez de modifier vos critères de recherche ou 
                    <a href="{{ route('public.catalogue') }}">réinitialiser les filtres</a>
                </p>
            </div>
        @endif
    </div>
</section>

<!-- Section d'aide -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="text-center">
                    <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                    <h5>Besoin d'aide ?</h5>
                    <p class="text-muted">Notre équipe est disponible pour vous accompagner dans votre recherche.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="text-center">
                    <i class="fas fa-calendar-check fa-3x text-success mb-3"></i>
                    <h5>Visite virtuelle</h5>
                    <p class="text-muted">Découvrez nos logements depuis chez vous avec nos visites virtuelles.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="text-center">
                    <i class="fas fa-shield-alt fa-3x text-warning mb-3"></i>
                    <h5>Location sécurisée</h5>
                    <p class="text-muted">Toutes nos transactions sont sécurisées et garanties.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.logement-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.logement-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.logement-image {
    height: 220px;
    object-fit: cover;
}

#filters-section {
    transition: all 0.3s ease;
}

.favorite-btn {
    transition: all 0.3s ease;
}

.favorite-btn:hover {
    transform: scale(1.1);
}

.favorite-btn.active i {
    color: #dc3545 !important;
}

@media (max-width: 768px) {
    .logement-image {
        height: 180px;
    }
}
</style>

<script>
function toggleFilters() {
    const filtersSection = document.getElementById('filters-section');
    if (filtersSection.style.display === 'none') {
        filtersSection.style.display = 'block';
        filtersSection.scrollIntoView({ behavior: 'smooth' });
    } else {
        filtersSection.style.display = 'none';
    }
}

function toggleFavorite(logementId) {
    const btn = event.currentTarget;
    const icon = btn.querySelector('i');
    
    // Toggle l'état
    btn.classList.toggle('active');
    
    if (btn.classList.contains('active')) {
        icon.classList.remove('far');
        icon.classList.add('fas');
        
        // Sauvegarder dans localStorage
        let favorites = JSON.parse(localStorage.getItem('favorites') || '[]');
        if (!favorites.includes(logementId)) {
            favorites.push(logementId);
            localStorage.setItem('favorites', JSON.stringify(favorites));
        }
    } else {
        icon.classList.remove('fas');
        icon.classList.add('far');
        
        // Supprimer du localStorage
        let favorites = JSON.parse(localStorage.getItem('favorites') || '[]');
        favorites = favorites.filter(id => id !== logementId);
        localStorage.setItem('favorites', JSON.stringify(favorites));
    }
}

// Restaurer les favoris au chargement
document.addEventListener('DOMContentLoaded', function() {
    const favorites = JSON.parse(localStorage.getItem('favorites') || '[]');
    favorites.forEach(logementId => {
        const btn = document.querySelector(`button[onclick="toggleFavorite(${logementId})"]`);
        if (btn) {
            btn.classList.add('active');
            const icon = btn.querySelector('i');
            icon.classList.remove('far');
            icon.classList.add('fas');
        }
    });
});
</script>
@endsection
