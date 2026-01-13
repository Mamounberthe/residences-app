@extends('layouts.app')

@section('title', 'GestResa - Résidences Meublées de Qualité')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6">
                <div class="hero-content">
                    <h1 class="display-4 fw-bold text-white mb-4">
                        Trouvez Votre Résidence Idéale
                    </h1>
                    <p class="lead text-white-50 mb-4">
                        Découvrez nos logements meublés de qualité dans les meilleures résidences. 
                        Confort, sécurité et services inclus pour un séjour exceptionnel.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('public.catalogue') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-search me-2"></i>
                            Explorer les Logements
                        </a>
                        <a href="#features" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-play-circle me-2"></i>
                            Découvrir
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image">
                    <img src="{{ asset('images/hero-residence.jpg') }}" alt="Résidence de luxe" 
                         class="img-fluid rounded-4 shadow-lg" 
                         onerror="this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistiques -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-item">
                    <h2 class="display-6 fw-bold text-primary">{{ $stats['total_residences'] }}</h2>
                    <p class="text-muted">Résidences</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-item">
                    <h2 class="display-6 fw-bold text-success">{{ $stats['logements_disponibles'] }}</h2>
                    <p class="text-muted">Logements Disponibles</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-item">
                    <h2 class="display-6 fw-bold text-info">{{ $stats['clients_actifs'] }}</h2>
                    <p class="text-muted">Clients Satisfaits</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-item">
                    <h2 class="display-6 fw-bold text-warning">24/7</h2>
                    <p class="text-muted">Support Client</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Logements en Vedette -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8">
                <h2 class="fw-bold">Logements en Vedette</h2>
                <p class="text-muted">Découvrez nos sélections de logements meublés</p>
            </div>
            <div class="col-lg-4 text-end">
                <a href="{{ route('public.catalogue') }}" class="btn btn-outline-primary">
                    Voir Tout
                    <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            @forelse($logementsDisponibles as $logement)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm logement-card">
                        <div class="position-relative">
                            <img src="{{ asset('images/logement-placeholder.jpg') }}" 
                                 alt="{{ $logement->reference }}" 
                                 class="card-img-top logement-image"
                                 onerror="this.src='https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'">
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge bg-success">Disponible</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $logement->reference }}</h5>
                            <p class="text-muted small mb-2">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $logement->residence->name ?? 'Résidence' }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-primary fw-bold">
                                    {{ number_format($logement->prix_mois, 0, ',', ' ') }} FCFA
                                    <small class="text-muted">/mois</small>
                                </span>
                                <span class="text-muted">
                                    <i class="fas fa-expand me-1"></i>
                                    {{ $logement->surface }} m²
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">
                                    <i class="fas fa-bed me-1"></i>
                                    {{ $logement->nombre_pieces }} pièces
                                </span>
                                <a href="{{ route('public.logement.show', $logement->id) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    Détails
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-home fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Aucun logement disponible</h4>
                    <p class="text-muted">Revenez bientôt pour découvrir nos nouvelles offres</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Services -->
<section id="features" class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="fw-bold">Nos Services Inclus</h2>
                <p class="text-muted">Tout ce dont vous avez besoin pour un séjour confortable</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-wifi fa-3x text-primary"></i>
                    </div>
                    <h5>Internet Haut Débit</h5>
                    <p class="text-muted small">WiFi gratuit dans toutes les résidences</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-shield-alt fa-3x text-success"></i>
                    </div>
                    <h5>Sécurité 24/7</h5>
                    <p class="text-muted small">Surveillance et gardiennage permanents</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-broom fa-3x text-info"></i>
                    </div>
                    <h5>Entretien Quotidien</h5>
                    <p class="text-muted small">Nettoyage des espaces communs</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-tools fa-3x text-warning"></i>
                    </div>
                    <h5>Maintenance</h5>
                    <p class="text-muted small">Interventions rapides et efficaces</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Témoignages -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="fw-bold">Ce Que Disent Nos Clients</h2>
                <p class="text-muted">Découvrez les expériences de nos résidents</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star text-warning"></i>
                            @endfor
                        </div>
                        <p class="card-text">
                            "Excellent service ! Le logement est exactement comme décrit, propre et bien équipé. 
                            La réactivité de l'équipe est remarquable."
                        </p>
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <i class="fas fa-user-circle fa-2x text-muted"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Marie S.</h6>
                                <small class="text-muted">Résident depuis 6 mois</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star text-warning"></i>
                            @endfor
                        </div>
                        <p class="card-text">
                            "Je recommande vivement ! La sécurité et le confort sont au rendez-vous. 
                            Les services inclus sont vraiment pratiques au quotidien."
                        </p>
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <i class="fas fa-user-circle fa-2x text-muted"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Jean-Pierre L.</h6>
                                <small class="text-muted">Résident depuis 1 an</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star text-warning"></i>
                            @endfor
                        </div>
                        <p class="card-text">
                            "Une expérience exceptionnelle ! L'équipe est toujours disponible et professionnelle. 
                            Le rapport qualité-prix est excellent."
                        </p>
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <i class="fas fa-user-circle fa-2x text-muted"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Aminata B.</h6>
                                <small class="text-muted">Résidente depuis 3 mois</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h3 class="fw-bold mb-3">Prêt à Trouver Votre Logement Idéal ?</h3>
                <p class="mb-0">Contactez-nous dès maintenant pour une visite ou pour réserver en ligne</p>
            </div>
            <div class="col-lg-4 text-end">
                <a href="{{ route('public.catalogue') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-search me-2"></i>
                    Commencer Maintenant
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.hero-section {
    background: linear-gradient(135deg, #1a56db 0%, #1e40af 100%);
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
    opacity: 0.1;
    z-index: 0;
}

.hero-content {
    position: relative;
    z-index: 1;
}

.hero-image {
    position: relative;
    z-index: 1;
}

.stat-item {
    padding: 1rem;
}

.feature-icon {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    border-radius: 50%;
    background: rgba(26, 86, 219, 0.1);
}

.logement-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.logement-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.logement-image {
    height: 200px;
    object-fit: cover;
}

.avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
}

@media (max-width: 768px) {
    .hero-section {
        min-height: auto;
        padding: 4rem 0;
    }
    
    .hero-content {
        text-align: center;
        margin-bottom: 2rem;
    }
}
</style>
@endsection
