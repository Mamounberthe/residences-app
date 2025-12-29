<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation - Nos Résidences</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #1abc9c;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .hero-section {
            background: linear-gradient(rgba(44, 62, 80, 0.8), rgba(44, 62, 80, 0.9)),
                        url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 50px;
        }

        .search-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(50, 50, 93, 0.1), 0 5px 15px rgba(0, 0, 0, 0.07);
            padding: 30px;
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }

        .property-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            height: 100%;
        }

        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .property-card-img {
            height: 200px;
            object-fit: cover;
        }

        .property-card-body {
            padding: 20px;
        }

        .property-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent-color);
        }

        .property-features {
            list-style: none;
            padding: 0;
            margin: 15px 0;
        }

        .property-features li {
            display: inline-block;
            margin-right: 15px;
            color: #666;
        }

        .property-features li i {
            color: var(--secondary-color);
            margin-right: 5px;
        }

        .btn-reserve {
            background: linear-gradient(135deg, var(--accent-color), #16a085);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-reserve:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(26, 188, 156, 0.3);
        }

        .availability-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
        }

        .badge-available {
            background-color: #2ecc71;
            color: white;
        }

        .badge-occupied {
            background-color: #e74c3c;
            color: white;
        }

        .form-control-custom {
            border: 2px solid #e1e8ed;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s;
        }

        .form-control-custom:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(26, 188, 156, 0.1);
        }

        .date-picker-group {
            position: relative;
        }

        .date-picker-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #95a5a6;
            z-index: 10;
        }

        .date-picker-group .form-control {
            padding-left: 45px;
        }

        .footer-custom {
            background-color: var(--primary-color);
            color: white;
            padding: 50px 0;
            margin-top: 100px;
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 50px 0;
            }

            .search-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('reservation.index') }}">
                <i class="fas fa-building me-2"></i>Résidences Vacances
            </a>

            <div class="d-flex align-items-center">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary me-2">
                        <i class="fas fa-tachometer-alt me-2"></i>Espace Pro
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">
                        <i class="fas fa-sign-in-alt me-2"></i>Connexion
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i>Inscription
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-3">Trouvez votre séjour parfait</h1>
                    <p class="lead mb-4">
                        Découvrez nos résidences de vacances exceptionnelles.
                        Confort, élégance et souvenirs inoubliables vous attendent.
                    </p>
                    <div class="d-flex align-items-center">
                        <div class="me-4">
                            <h3 class="fw-bold mb-0">150+</h3>
                            <small>Logements</small>
                        </div>
                        <div class="me-4">
                            <h3 class="fw-bold mb-0">4.8</h3>
                            <small>Note moyenne</small>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0">98%</h3>
                            <small>Satisfaction</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Form -->
    <div class="container">
        <div class="search-card">
            <form action="{{ route('reservation.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="date-picker-group">
                            <i class="fas fa-calendar-alt"></i>
                            <input type="date" class="form-control form-control-custom"
                                   name="date_debut" value="{{ $dateDebut }}" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="date-picker-group">
                            <i class="fas fa-calendar-check"></i>
                            <input type="date" class="form-control form-control-custom"
                                   name="date_fin" value="{{ $dateFin }}" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <select class="form-select form-control-custom" name="residence_id">
                            <option value="">Toutes les résidences</option>
                            @foreach($residences as $residence)
                                <option value="{{ $residence->id }}"
                                        {{ $residenceId == $residence->id ? 'selected' : '' }}>
                                    {{ $residence->name }} - {{ $residence->city }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-reserve w-100">
                            <i class="fas fa-search me-2"></i>Rechercher
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Results -->
    <div class="container mt-5">
        @if($logements->count() > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <h3 class="fw-bold">
                        <i class="fas fa-home me-2"></i>
                        {{ $logements->count() }} logements disponibles
                    </h3>
                    <p class="text-muted">
                        pour votre séjour du {{ \Carbon\Carbon::parse($dateDebut)->format('d/m/Y') }}
                        au {{ \Carbon\Carbon::parse($dateFin)->format('d/m/Y') }}
                    </p>
                </div>
            </div>

            <div class="row g-4">
                @foreach($logements as $logement)
                <div class="col-lg-4 col-md-6">
                    <div class="property-card">
                        <!-- Status Badge -->
                        <div class="availability-badge badge-{{ $logement->status == 'libre' ? 'available' : 'occupied' }}">
                            {{ $logement->status == 'libre' ? 'Disponible' : 'Occupé' }}
                        </div>

                        <!-- Image -->
                        <img src="https://images.unsplash.com/photo-1613977257363-707ba9348227?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                             class="property-card-img" alt="{{ $logement->reference }}">

                        <div class="property-card-body">
                            <!-- Title -->
                            <h5 class="fw-bold">{{ $logement->reference }}</h5>
                            <p class="text-muted mb-2">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                {{ $logement->residence->name }}, {{ $logement->residence->city }}
                            </p>

                            <!-- Features -->
                            <ul class="property-features">
                                <li><i class="fas fa-ruler-combined"></i> {{ $logement->surface }} m²</li>
                                <li><i class="fas fa-bed"></i> {{ $logement->type }}</li>
                                <li><i class="fas fa-users"></i> 4 pers.</li>
                            </ul>

                            <!-- Price -->
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <div>
                                    <span class="property-price">
                                        {{ number_format($logement->prix_nuit, 0, ',', ' ') }} FCFA
                                    </span>
                                    <small class="text-muted d-block">/ nuit</small>
                                </div>

                                <a href="{{ route('reservation.show', ['logement' => $logement->id, 'date_debut' => $dateDebut, 'date_fin' => $dateFin]) }}"
                                   class="btn btn-reserve">
                                    Réserver
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

        @elseif($dateDebut && $dateFin)
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-search fa-3x text-muted"></i>
                </div>
                <h3 class="fw-bold mb-3">Aucun logement disponible</h3>
                <p class="text-muted mb-4">
                    Aucun logement n'est disponible pour les dates sélectionnées.
                    Veuillez modifier vos critères de recherche.
                </p>
                <a href="{{ route('reservation.index') }}" class="btn btn-primary">
                    <i class="fas fa-redo me-2"></i>Nouvelle recherche
                </a>
            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-calendar-alt fa-3x text-primary"></i>
                </div>
                <h3 class="fw-bold mb-3">Recherchez votre séjour</h3>
                <p class="text-muted">
                    Sélectionnez vos dates de séjour pour découvrir nos logements disponibles
                </p>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h4 class="fw-bold mb-4">
                        <i class="fas fa-building me-2"></i>Résidences Vacances
                    </h4>
                    <p>
                        Des séjours mémorables dans nos résidences d'exception.
                        Confort, qualité et service premium.
                    </p>
                </div>

                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold mb-4">Contact</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i> +33 1 23 45 67 89
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i> contact@residences-vacances.com
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt me-2"></i> 123 Avenue des Champs, Paris
                        </li>
                    </ul>
                </div>

                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold mb-4">Liens rapides</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('reservation.index') }}" class="text-light">Réserver un séjour</a></li>
                        <li class="mb-2"><a href="#" class="text-light">Nos résidences</a></li>
                        <li class="mb-2"><a href="#" class="text-light">Contact</a></li>
                        <li><a href="#" class="text-light">Mentions légales</a></li>
                    </ul>
                </div>
            </div>

            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">

            <div class="text-center">
                <p class="mb-0">
                    &copy; {{ date('Y') }} Résidences Vacances. Tous droits réservés.
                </p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Date picker restrictions
        const today = new Date().toISOString().split('T')[0];
        document.querySelector('input[name="date_debut"]').min = today;

        // Update end date min when start date changes
        document.querySelector('input[name="date_debut"]').addEventListener('change', function() {
            document.querySelector('input[name="date_fin"]').min = this.value;
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
