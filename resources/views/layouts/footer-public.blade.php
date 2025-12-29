<!-- Footer Public -->
<footer class="footer bg-dark text-light py-5 mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="footer-brand mb-4">
                    <h4 class="text-white mb-3">
                        <i class="fas fa-building me-2"></i>
                        GestResa
                    </h4>
                    <p class="text-muted mb-4">
                        Système de gestion résidentielle moderne et efficace pour optimiser la gestion de vos propriétés.
                        Simplifiez votre quotidien avec notre plateforme intuitive.
                    </p>
                    <div class="app-badges">
                        <span class="badge bg-primary mb-2 me-2">
                            <i class="fas fa-shield-alt me-1"></i>Sécurisé
                        </span>
                        <span class="badge bg-success mb-2 me-2">
                            <i class="fas fa-bolt me-1"></i>Rapide
                        </span>
                        <span class="badge bg-info mb-2">
                            <i class="fas fa-mobile-alt me-1"></i>Responsive
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-4">
                <h6 class="text-white mb-3">Navigation</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="{{ route('login') }}" class="text-muted text-decoration-none footer-link">
                            <i class="fas fa-sign-in-alt me-1"></i> Connexion
                        </a>
                    </li>
                    @if (Route::has('register'))
                        <li class="mb-2">
                            <a href="{{ route('register') }}" class="text-muted text-decoration-none footer-link">
                                <i class="fas fa-user-plus me-1"></i> Inscription
                            </a>
                        </li>
                    @endif
                    <li class="mb-2">
                        <a href="{{ route('about') }}" class="text-muted text-decoration-none footer-link">
                            <i class="fas fa-info-circle me-1"></i> À propos
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('features') }}" class="text-muted text-decoration-none footer-link">
                            <i class="fas fa-star me-1"></i> Fonctionnalités
                        </a>
                    </li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-4">
                <h6 class="text-white mb-3">Support</h6>
                <ul class="list-unstyled text-muted">
                    @if (Route::has('password.request'))
                        <li class="mb-2">
                            <a href="{{ route('password.request') }}" class="text-muted text-decoration-none footer-link">
                                <i class="fas fa-key me-1"></i> Mot de passe oublié
                            </a>
                        </li>
                    @endif
                    <li class="mb-2">
                        <a href="{{ route('faq') }}" class="text-muted text-decoration-none footer-link">
                            <i class="fas fa-question-circle me-1"></i> FAQ
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('contact') }}" class="text-muted text-decoration-none footer-link">
                            <i class="fas fa-headset me-1"></i> Support technique
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('docs') }}" class="text-muted text-decoration-none footer-link">
                            <i class="fas fa-book me-1"></i> Documentation
                        </a>
                    </li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-4">
                <h6 class="text-white mb-3">Contact & Newsletter</h6>
                <ul class="list-unstyled text-muted mb-4">
                    <li class="mb-3">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-envelope mt-1 me-2"></i>
                            <div>
                                <small class="d-block">Email</small>
                                <a href="mailto:support@gestresa.com" class="text-white text-decoration-none">
                                    support@gestresa.com
                                </a>
                            </div>
                        </div>
                    </li>
                    <li class="mb-3">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-phone mt-1 me-2"></i>
                            <div>
                                <small class="d-block">Téléphone</small>
                                <a href="tel:+221331234567" class="text-white text-decoration-none">
                                    +221 33 123 45 67
                                </a>
                            </div>
                        </div>
                    </li>
                    <li class="mb-3">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-map-marker-alt mt-1 me-2"></i>
                            <div>
                                <small class="d-block">Adresse</small>
                                <span>Dakar, Sénégal</span>
                            </div>
                        </div>
                    </li>
                </ul>

                <!-- Newsletter -->
                <div class="newsletter">
                    <small class="d-block text-muted mb-2">Inscrivez-vous à notre newsletter</small>
                    <div class="input-group">
                        <input type="email" class="form-control form-control-sm" placeholder="Votre email">
                        <button class="btn btn-primary btn-sm" type="button">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="text-muted mb-0">
                    &copy; {{ date('Y') }} GestResa. Tous droits réservés.
                </p>
                <small class="text-muted">
                    <a href="{{ route('privacy') }}" class="text-muted text-decoration-none me-3">Confidentialité</a>
                    <a href="{{ route('terms') }}" class="text-muted text-decoration-none">Conditions d'utilisation</a>
                </small>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="social-links">
                    <a href="#" class="text-muted me-3 social-icon" data-bs-toggle="tooltip" title="Facebook">
                        <i class="fab fa-facebook fa-lg"></i>
                    </a>
                    <a href="#" class="text-muted me-3 social-icon" data-bs-toggle="tooltip" title="Twitter">
                        <i class="fab fa-twitter fa-lg"></i>
                    </a>
                    <a href="#" class="text-muted me-3 social-icon" data-bs-toggle="tooltip" title="LinkedIn">
                        <i class="fab fa-linkedin fa-lg"></i>
                    </a>
                    <a href="#" class="text-muted social-icon" data-bs-toggle="tooltip" title="Instagram">
                        <i class="fab fa-instagram fa-lg"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
.footer {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.footer-link {
    transition: all 0.3s ease;
    display: inline-block;
}

.footer-link:hover {
    color: #fff !important;
    transform: translateX(5px);
}

.social-links a {
    font-size: 1.2rem;
    transition: all 0.3s ease;
    display: inline-block;
}

.social-icon:hover {
    color: #fff !important;
    transform: translateY(-3px);
}

.newsletter .input-group {
    max-width: 300px;
}

.newsletter .form-control {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
}

.newsletter .form-control::placeholder {
    color: rgba(255, 255, 255, 0.6);
}

.newsletter .btn {
    background: var(--primary);
    border-color: var(--primary);
}

.newsletter .btn:hover {
    background: var(--primary-dark);
    border-color: var(--primary-dark);
}

.app-badges .badge {
    padding: 0.5em 0.8em;
    font-size: 0.8rem;
    font-weight: 500;
}

@media (max-width: 768px) {
    .footer {
        text-align: center;
    }

    .newsletter .input-group {
        margin: 0 auto;
    }

    .social-links {
        justify-content: center;
        margin-top: 1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips for social icons
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('.social-icon'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Newsletter form submission
    const newsletterForm = document.querySelector('.newsletter');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input').value;
            if (email) {
                // Submit newsletter subscription
                console.log('Subscribing email:', email);
                alert('Merci pour votre inscription à notre newsletter !');
                this.reset();
            }
        });
    }
});
</script>
