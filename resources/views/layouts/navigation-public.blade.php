<!-- Navigation Publique -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid px-4">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ route('public.home') }}">
            <div class="d-flex align-items-center">
                <div class="logo-icon me-2">
                    <i class="fas fa-building"></i>
                </div>
                <div>
                    <span class="fw-bold">GestResa</span>
                    <small class="d-block text-white-50 small">Gestion Résidentielle</small>
                </div>
            </div>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <!-- Features -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="featuresDropdown" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-star me-1"></i> Fonctionnalités
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="featuresDropdown">
                        <div class="dropdown-header">
                            <h6 class="mb-1">Toutes les fonctionnalités</h6>
                            <small class="text-muted">Gestion complète de vos résidences</small>
                        </div>
                        <div class="row g-0">
                            <div class="col-6">
                                <a class="dropdown-item" href="#">
                                    <div class="feature-icon mb-2">
                                        <i class="fas fa-home"></i>
                                    </div>
                                    <div>
                                        <strong>Gestion des Logements</strong>
                                        <small class="d-block text-muted">Suivi et gestion</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a class="dropdown-item" href="#">
                                    <div class="feature-icon mb-2">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div>
                                        <strong>Séjours & Réservations</strong>
                                        <small class="d-block text-muted">Planning complet</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a class="dropdown-item" href="#">
                                    <div class="feature-icon mb-2">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <div>
                                        <strong>Analytics & Rapports</strong>
                                        <small class="d-block text-muted">Statistiques détaillées</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a class="dropdown-item" href="#">
                                    <div class="feature-icon mb-2">
                                        <i class="fas fa-file-invoice-dollar"></i>
                                    </div>
                                    <div>
                                        <strong>Gestion Financière</strong>
                                        <small class="d-block text-muted">Paiements & Dépenses</small>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- Pricing -->
                <li class="nav-item">
                    <a class="nav-link" href="#pricing">
                        <i class="fas fa-tags me-1"></i> Tarifs
                    </a>
                </li>

                <!-- Contact -->
                <li class="nav-item">
                    <a class="nav-link" href="#contact">
                        <i class="fas fa-phone me-1"></i> Contact
                    </a>
                </li>

                <!-- Documentation -->
                <li class="nav-item">
                    <a class="nav-link" href="#docs">
                        <i class="fas fa-book me-1"></i> Documentation
                    </a>
                </li>

                <!-- Divider -->
                <li class="nav-item">
                    <div class="nav-divider mx-3"></div>
                </li>

                <!-- Login Button -->
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-light btn-sm px-3 me-2" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt me-1"></i> Connexion
                    </a>
                </li>

                <!-- Register Button -->
                @if (Route::has('register'))
                    <li class="nav-item">
                        <a class="nav-link btn btn-light btn-sm px-3 text-primary fw-bold" href="{{ route('register') }}">
                            <i class="fas fa-user-plus me-1"></i> Inscription
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<!-- Language Selector (Floating) -->
<div class="position-fixed bottom-3 end-3 z-3">
    <div class="dropdown">
        <button class="btn btn-light btn-sm shadow-sm rounded-pill px-3" type="button"
                data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-globe me-1"></i>
            <span class="d-none d-md-inline">Français</span>
            <i class="fas fa-chevron-down ms-1 small"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
            <li><a class="dropdown-item active" href="#">
                <i class="fas fa-check text-success me-2"></i>
                Français
            </a></li>
            <li><a class="dropdown-item" href="#">
                <i class="flag-icon flag-icon-gb me-2"></i>
                English
            </a></li>
            <li><a class="dropdown-item" href="#">
                <i class="flag-icon flag-icon-es me-2"></i>
                Español
            </a></li>
        </ul>
    </div>
</div>

<style>
    /* Base Navbar Styles */
    .navbar {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        box-shadow: 0 4px 12px rgba(26, 86, 219, 0.15);
        padding: 0.75rem 0;
        transition: all 0.3s ease;
        position: sticky;
        top: 0;
        z-index: 1030;
    }

    .navbar.scrolled {
        padding: 0.5rem 0;
        box-shadow: 0 2px 8px rgba(26, 86, 219, 0.2);
    }

    /* Logo Styles */
    .logo-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.125rem;
    }

    .navbar-brand {
        font-size: 1.25rem;
        font-weight: 700;
        transition: transform 0.3s ease;
    }

    .navbar-brand:hover {
        transform: translateY(-1px);
    }

    /* Navigation Links */
    .nav-link {
        color: rgba(255, 255, 255, 0.9) !important;
        font-weight: 500;
        padding: 0.5rem 1rem !important;
        border-radius: 6px;
        transition: all 0.2s ease;
        position: relative;
    }

    .nav-link:hover {
        color: white !important;
        background: rgba(255, 255, 255, 0.1);
        transform: translateY(-1px);
    }

    .nav-link.active {
        color: white !important;
        background: rgba(255, 255, 255, 0.15);
        font-weight: 600;
    }

    /* Dropdown Menu */
    .dropdown-menu {
        border: none;
        border-radius: 12px;
        margin-top: 0.5rem;
        min-width: 300px;
        padding: 0;
        overflow: hidden;
    }

    .dropdown-header {
        padding: 1rem 1.25rem;
        background: linear-gradient(to right, #f8fafc, #ffffff);
        border-bottom: 1px solid #e2e8f0;
    }

    .dropdown-header h6 {
        color: #1e293b;
        font-weight: 600;
        margin: 0;
    }

    .dropdown-item {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }

    .dropdown-item:last-child {
        border-bottom: none;
    }

    .dropdown-item:hover {
        background: #f8fafc;
        transform: translateX(4px);
    }

    .feature-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        margin-right: 0.75rem;
    }

    /* Feature Grid */
    .row.g-0 .dropdown-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 1rem;
    }

    .row.g-0 .feature-icon {
        margin-right: 0;
        margin-bottom: 0.75rem;
    }

    /* Buttons */
    .btn-outline-light {
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: white;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-outline-light:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.15);
    }

    .btn-light {
        background: white;
        color: var(--primary);
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-light:hover {
        background: #f8fafc;
        color: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(255, 255, 255, 0.2);
    }

    /* Divider */
    .nav-divider {
        width: 1px;
        height: 24px;
        background: rgba(255, 255, 255, 0.2);
    }

    /* Language Selector */
    .dropdown .btn-light {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .dropdown .btn-light:hover {
        background: white;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .flag-icon {
        display: inline-block;
        width: 20px;
        height: 15px;
        background-size: cover;
        border-radius: 2px;
    }

    .flag-icon-gb {
        background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 30"><clipPath id="t"><path d="M30,15 h30 v15 z v15 h-30 z h-30 v-15 z v-15 h30 z"/></clipPath><path d="M0,0 v30 h60 v-30 z" fill="#00247d"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/><path d="M0,0 L60,30 M60,0 L0,30" clip-path="url(#t)" stroke="#cf142b" stroke-width="4"/><path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/><path d="M30,0 v30 M0,15 h60" stroke="#cf142b" stroke-width="6"/></svg>');
    }

    .flag-icon-es {
        background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 30"><path d="M0,0 h60 v10 h-60 z" fill="#c60b1e"/><path d="M0,10 h60 v10 h-60 z" fill="#ffc400"/><path d="M0,20 h60 v10 h-60 z" fill="#c60b1e"/></svg>');
    }

    /* Mobile adjustments */
    @media (max-width: 992px) {
        .navbar-nav {
            padding: 1rem 0;
        }

        .nav-link {
            padding: 0.75rem 0 !important;
        }

        .dropdown-menu {
            border: none;
            box-shadow: none;
            background: rgba(255, 255, 255, 0.05);
            margin: 0;
            padding-left: 1.5rem;
        }

        .dropdown-header {
            background: transparent;
            color: rgba(255, 255, 255, 0.8);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .dropdown-item {
            color: rgba(255, 255, 255, 0.8);
            border-color: rgba(255, 255, 255, 0.05);
        }

        .dropdown-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .feature-icon {
            background: rgba(255, 255, 255, 0.2);
        }

        .btn-outline-light,
        .btn-light {
            display: block;
            width: 100%;
            margin: 0.25rem 0;
            text-align: center;
        }

        .nav-divider {
            display: none;
        }
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }
    }

    /* Dark mode support */
    @media (prefers-color-scheme: dark) {
        .dropdown-menu {
            background: #1e293b;
            border-color: #334155;
        }

        .dropdown-header {
            background: linear-gradient(to right, #0f172a, #1e293b);
            border-color: #334155;
        }

        .dropdown-header h6 {
            color: #e2e8f0;
        }

        .dropdown-header small {
            color: #94a3b8;
        }

        .dropdown-item {
            color: #cbd5e1;
            border-color: #334155;
        }

        .dropdown-item:hover {
            background: #0f172a;
            color: white;
        }

        .feature-icon {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        }
    }

    /* Animations */
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .navbar-nav .nav-item {
        animation: fadeInDown 0.3s ease-out;
        animation-fill-mode: both;
    }

    .navbar-nav .nav-item:nth-child(1) { animation-delay: 0.1s; }
    .navbar-nav .nav-item:nth-child(2) { animation-delay: 0.2s; }
    .navbar-nav .nav-item:nth-child(3) { animation-delay: 0.3s; }
    .navbar-nav .nav-item:nth-child(4) { animation-delay: 0.4s; }
    .navbar-nav .nav-item:nth-child(5) { animation-delay: 0.5s; }
    .navbar-nav .nav-item:nth-child(6) { animation-delay: 0.6s; }
    .navbar-nav .nav-item:nth-child(7) { animation-delay: 0.7s; }

    /* Search bar (optional) */
    .navbar-search {
        position: relative;
        margin: 0 1rem;
    }

    .navbar-search input {
        width: 200px;
        padding: 0.5rem 1rem 0.5rem 2.5rem;
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }

    .navbar-search input::placeholder {
        color: rgba(255, 255, 255, 0.6);
    }

    .navbar-search input:focus {
        width: 250px;
        background: rgba(255, 255, 255, 0.15);
        border-color: white;
        outline: none;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
    }

    .navbar-search i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.7);
    }

    /* Notification badge */
    .nav-notification {
        position: relative;
    }

    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #ef4444;
        border: 2px solid var(--primary);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
</style>

<script>
    // Navbar scroll effect
    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.querySelector('.navbar');

        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Initialize dropdowns
        const dropdowns = document.querySelectorAll('.dropdown-toggle');
        dropdowns.forEach(dropdown => {
            dropdown.addEventListener('click', function(e) {
                const menu = this.nextElementSibling;
                if (menu) {
                    menu.classList.toggle('show');
                }
            });
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.matches('.dropdown-toggle') &&
                !e.target.closest('.dropdown-menu')) {
                const openMenus = document.querySelectorAll('.dropdown-menu.show');
                openMenus.forEach(menu => {
                    menu.classList.remove('show');
                });
            }
        });

        // Mobile menu animation
        const navbarToggler = document.querySelector('.navbar-toggler');
        const navbarCollapse = document.querySelector('.navbar-collapse');

        if (navbarToggler && navbarCollapse) {
            navbarToggler.addEventListener('click', function() {
                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                this.setAttribute('aria-expanded', !isExpanded);
                navbarCollapse.classList.toggle('show');
            });
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');

                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);

                    if (target) {
                        window.scrollTo({
                            top: target.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });
    });
</script>
