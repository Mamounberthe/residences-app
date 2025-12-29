<!-- Main Navigation -->
<nav x-data="{ open: false }" class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container-fluid px-4">
        <!-- Logo & Brand -->
        <div class="navbar-brand">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none">
                <div class="logo-icon me-2">
                    <i class="fas fa-building"></i>
                </div>
                <div>
                    <span class="fw-bold text-dark">GestResa</span>
                    <small class="d-block text-muted small">Dashboard</small>
                </div>
            </a>
        </div>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" @click="open = !open">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Content -->
        <div class="collapse navbar-collapse" :class="{ 'show': open }">
            <!-- Left Navigation -->
            <ul class="navbar-nav me-auto">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt me-1"></i>
                        Tableau de bord
                    </a>
                </li>

                <!-- Quick Actions Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="quickActions" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bolt me-1"></i>
                        Actions rapides
                    </a>
                    <div class="dropdown-menu shadow border-0" aria-labelledby="quickActions">
                        <a href="{{ route('admin.sejours.create') }}" class="dropdown-item">
                            <i class="fas fa-calendar-plus text-primary me-2"></i>
                            Nouveau séjour
                        </a>
                        <a href="{{ route('admin.paiements.create') }}" class="dropdown-item">
                            <i class="fas fa-credit-card text-success me-2"></i>
                            Paiement
                        </a>
                        <a href="{{ route('admin.incidents.create') }}" class="dropdown-item">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                            Incident
                        </a>
                        <a href="{{ route('admin.depenses.create') }}" class="dropdown-item">
                            <i class="fas fa-receipt text-info me-2"></i>
                            Dépense
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('admin.clients.create') }}" class="dropdown-item">
                            <i class="fas fa-user-plus text-secondary me-2"></i>
                            Nouveau client
                        </a>
                    </div>
                </li>

                <!-- Notifications -->
                <li class="nav-item">
                    <a href="{{ route('admin.notifications.index') }}"
                       class="nav-link position-relative">
                        <i class="fas fa-bell me-1"></i>
                        Notifications
                        @php
                            $unreadNotifications = auth()->user()->unreadNotifications()->count() ?? 0;
                        @endphp
                        @if($unreadNotifications > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $unreadNotifications }}
                            </span>
                        @endif
                    </a>
                </li>
            </ul>

            <!-- Right Navigation -->
            <ul class="navbar-nav ms-auto align-items-center">
                <!-- Search -->
                <li class="nav-item me-3">
                    <div class="nav-search">
                        <i class="fas fa-search"></i>
                        <input type="text" class="form-control" placeholder="Rechercher...">
                    </div>
                </li>

                <!-- Messages -->
                <li class="nav-item dropdown">
                    <a class="nav-link position-relative" href="#" id="messagesDropdown" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-envelope"></i>
                        @php
                            $unreadMessages = 0; // Remplacez par votre logique
                        @endphp
                        @if($unreadMessages > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning">
                                {{ $unreadMessages }}
                            </span>
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 300px;">
                        <div class="dropdown-header">
                            <h6 class="mb-1">Messages</h6>
                            <small class="text-muted">{{ $unreadMessages }} non lus</small>
                        </div>
                        <div class="dropdown-messages">
                            <!-- Message items would go here -->
                            <div class="message-item">
                                <div class="message-avatar">
                                    <div class="avatar-initials bg-primary">JD</div>
                                </div>
                                <div class="message-content">
                                    <h6>Jean Dupont</h6>
                                    <p>Problème de plomberie...</p>
                                    <small>Il y a 2 heures</small>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-footer">
                            <a href="#" class="btn btn-outline-primary btn-sm w-100">
                                Voir tous les messages
                            </a>
                        </div>
                    </div>
                </li>

                <!-- User Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown"
                       role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar me-2">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <div class="d-none d-md-block">
                            <span class="fw-medium">{{ auth()->user()->name }}</span>
                            <small class="d-block text-muted small">
                                @if(auth()->user()->hasRole('admin'))
                                    Administrateur
                                @elseif(auth()->user()->hasRole('manager'))
                                    Gestionnaire
                                @else
                                    Utilisateur
                                @endif
                            </small>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow border-0">
                        <!-- User Info -->
                        <div class="dropdown-header">
                            <div class="d-flex align-items-center">
                                <div class="user-avatar-lg me-3">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                                    <small class="text-muted">{{ auth()->user()->email }}</small>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown-divider"></div>

                        <!-- Menu Items -->
                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            <i class="fas fa-user me-2"></i>
                            Mon profil
                        </a>
                        <a href="{{ route('admin.settings.index') }}" class="dropdown-item">
                            <i class="fas fa-cog me-2"></i>
                            Paramètres
                        </a>


                        <div class="dropdown-divider"></div>

                        <!-- Status -->
                        <div class="dropdown-status">
                            <small class="text-muted d-block mb-2">Statut</small>
                            <div class="status-indicator online">
                                <span class="status-dot"></span>
                                En ligne
                            </div>
                        </div>

                        <div class="dropdown-divider"></div>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </li>

                <!-- Dark Mode Toggle -->
                <li class="nav-item">
                    <button class="nav-link btn btn-link" id="darkModeToggle">
                        <i class="fas fa-moon"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="nav-progress" id="navProgress"></div>
</nav>

<style>
    /* Base Navbar Styles */
    .navbar {
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        padding: 0.75rem 0;
        position: sticky;
        top: 0;
        z-index: 1030;
        background: white !important;
        transition: all 0.3s ease;
    }

    .navbar.scrolled {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        padding: 0.5rem 0;
    }

    /* Logo */
    .logo-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.125rem;
    }

    .navbar-brand span {
        font-size: 1.25rem;
        font-weight: 700;
    }

    /* Navigation Links */
    .nav-link {
        color: #475569 !important;
        font-weight: 500;
        padding: 0.5rem 1rem !important;
        border-radius: 6px;
        transition: all 0.2s ease;
        position: relative;
    }

    .nav-link:hover {
        color: var(--primary) !important;
        background: rgba(26, 86, 219, 0.05);
    }

    .nav-link.active {
        color: var(--primary) !important;
        background: rgba(26, 86, 219, 0.1);
        font-weight: 600;
    }

    .nav-link.active::before {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 20px;
        height: 3px;
        background: linear-gradient(to right, var(--primary), var(--primary-light));
        border-radius: 3px;
    }

    /* Search Bar */
    .nav-search {
        position: relative;
        width: 200px;
    }

    .nav-search i {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        z-index: 2;
    }

    .nav-search input {
        width: 100%;
        padding: 0.5rem 0.75rem 0.5rem 2.5rem;
        border: 2px solid #e2e8f0;
        border-radius: 20px;
        font-size: 0.875rem;
        transition: all 0.3s ease;
        background: #f8fafc;
    }

    .nav-search input:focus {
        width: 250px;
        background: white;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(26, 86, 219, 0.1);
        outline: none;
    }

    /* User Avatar */
    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .user-avatar-lg {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
    }

    /* Dropdowns */
    .dropdown-menu {
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        margin-top: 0.75rem;
        padding: 0;
        overflow: hidden;
        animation: dropdownFade 0.2s ease-out;
    }

    @keyframes dropdownFade {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dropdown-header {
        padding: 1rem 1.25rem;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .dropdown-header h6 {
        color: #1e293b;
        font-weight: 600;
        margin: 0;
    }

    .dropdown-item {
        padding: 0.75rem 1.25rem;
        color: #475569;
        transition: all 0.2s ease;
        border-bottom: 1px solid #f1f5f9;
    }

    .dropdown-item:last-child {
        border-bottom: none;
    }

    .dropdown-item:hover {
        background: #f8fafc;
        color: var(--primary);
        padding-left: 1.5rem;
    }

    .dropdown-item i {
        width: 20px;
        text-align: center;
    }

    /* Message Dropdown */
    .dropdown-messages {
        max-height: 300px;
        overflow-y: auto;
        padding: 0.5rem 0;
    }

    .message-item {
        display: flex;
        align-items: center;
        padding: 0.75rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }

    .message-item:hover {
        background: #f8fafc;
    }

    .message-avatar {
        margin-right: 0.75rem;
    }

    .message-content {
        flex: 1;
    }

    .message-content h6 {
        font-size: 0.875rem;
        font-weight: 600;
        margin: 0 0 0.25rem 0;
        color: #1e293b;
    }

    .message-content p {
        font-size: 0.8rem;
        color: #64748b;
        margin: 0 0 0.25rem 0;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .message-content small {
        font-size: 0.7rem;
        color: #94a3b8;
    }

    .dropdown-footer {
        padding: 0.75rem 1.25rem;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    /* Status Indicator */
    .dropdown-status {
        padding: 0.75rem 1.25rem;
    }

    .status-indicator {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: #475569;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }

    .status-indicator.online .status-dot {
        background: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    .status-indicator.offline .status-dot {
        background: #94a3b8;
    }

    .status-indicator.busy .status-dot {
        background: #ef4444;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    /* Progress Bar */
    .nav-progress {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0%;
        height: 3px;
        background: linear-gradient(to right, var(--primary), var(--primary-light));
        transition: width 0.3s ease;
        z-index: 1031;
    }

    /* Dark Mode Toggle */
    #darkModeToggle {
        color: #64748b;
        transition: all 0.3s ease;
    }

    #darkModeToggle:hover {
        color: var(--primary);
        transform: rotate(30deg);
    }

    /* Badges */
    .badge {
        font-size: 0.7rem;
        padding: 0.2rem 0.4rem;
        font-weight: 600;
    }

    /* Mobile Adjustments */
    @media (max-width: 992px) {
        .navbar-collapse {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-top: 1px solid #e2e8f0;
            max-height: calc(100vh - 60px);
            overflow-y: auto;
            padding: 1rem;
        }

        .nav-search {
            width: 100%;
            margin: 0.5rem 0;
        }

        .nav-search input:focus {
            width: 100%;
        }

        .dropdown-menu {
            position: static !important;
            transform: none !important;
            box-shadow: none;
            border: 1px solid #e2e8f0;
            margin: 0.5rem 0;
        }

        .nav-link.active::before {
            display: none;
        }
    }

    /* Dark Mode Support */
    body.dark-mode .navbar {
        background: #1e293b !important;
        border-color: #334155;
    }

    body.dark-mode .nav-link {
        color: #cbd5e1 !important;
    }

    body.dark-mode .nav-link:hover {
        color: #60a5fa !important;
        background: rgba(59, 130, 246, 0.1);
    }

    body.dark-mode .nav-link.active {
        color: #60a5fa !important;
        background: rgba(59, 130, 246, 0.15);
    }

    body.dark-mode .nav-search input {
        background: #0f172a;
        border-color: #475569;
        color: #e2e8f0;
    }

    body.dark-mode .nav-search input:focus {
        background: #0f172a;
        border-color: #60a5fa;
    }

    body.dark-mode .nav-search i {
        color: #94a3b8;
    }

    body.dark-mode .dropdown-menu {
        background: #1e293b;
        border-color: #334155;
    }

    body.dark-mode .dropdown-header {
        background: #0f172a;
        border-color: #334155;
    }

    body.dark-mode .dropdown-header h6 {
        color: #e2e8f0;
    }

    body.dark-mode .dropdown-item {
        color: #cbd5e1;
        border-color: #334155;
    }

    body.dark-mode .dropdown-item:hover {
        background: #0f172a;
        color: #60a5fa;
    }

    body.dark-mode .message-item {
        border-color: #334155;
    }

    body.dark-mode .message-item:hover {
        background: #0f172a;
    }

    body.dark-mode .message-content h6 {
        color: #e2e8f0;
    }

    body.dark-mode .dropdown-footer {
        background: #0f172a;
        border-color: #334155;
    }

    body.dark-mode .status-indicator {
        color: #cbd5e1;
    }

    /* Animations */
    .fade-enter-active, .fade-leave-active {
        transition: opacity 0.3s;
    }
    .fade-enter, .fade-leave-to {
        opacity: 0;
    }
</style>

<script>
    // Alpine.js for mobile menu
    document.addEventListener('alpine:init', () => {
        // Mobile menu functionality handled by x-data
    });

    // Navbar scroll effect
    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.querySelector('.navbar');
        const progressBar = document.getElementById('navProgress');

        window.addEventListener('scroll', function() {
            // Add scrolled class
            if (window.scrollY > 20) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }

            // Update progress bar
            if (progressBar) {
                const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
                const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const scrolled = (winScroll / height) * 100;
                progressBar.style.width = scrolled + "%";
            }
        });

        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Dark mode toggle
        const darkModeToggle = document.getElementById('darkModeToggle');
        const darkModeIcon = darkModeToggle.querySelector('i');

        darkModeToggle.addEventListener('click', function() {
            document.body.classList.toggle('dark-mode');

            // Update icon
            if (document.body.classList.contains('dark-mode')) {
                darkModeIcon.className = 'fas fa-sun';
                localStorage.setItem('darkMode', 'enabled');
            } else {
                darkModeIcon.className = 'fas fa-moon';
                localStorage.setItem('darkMode', 'disabled');
            }
        });

        // Check for saved dark mode preference
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.body.classList.add('dark-mode');
            darkModeIcon.className = 'fas fa-sun';
        }

        // Search functionality
        const searchInput = document.querySelector('.nav-search input');
        if (searchInput) {
            let searchTimeout;

            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);

                searchTimeout = setTimeout(() => {
                    const query = this.value.trim();

                    if (query.length > 2) {
                        // Perform search (you would implement this)
                        console.log('Searching for:', query);
                    }
                }, 500);
            });

            // Clear search on escape
            searchInput.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    this.value = '';
                    this.blur();
                }
            });
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown') && !e.target.closest('.navbar-toggler')) {
                const dropdowns = document.querySelectorAll('.dropdown-menu.show');
                dropdowns.forEach(dropdown => {
                    dropdown.classList.remove('show');
                });

                // Also close mobile menu
                const navbarCollapse = document.querySelector('.navbar-collapse.show');
                if (navbarCollapse && !e.target.closest('.navbar-collapse')) {
                    navbarCollapse.classList.remove('show');
                    document.querySelector('.navbar-toggler').setAttribute('aria-expanded', 'false');
                }
            }
        });

        // Notification badge animation
        const notificationBadges = document.querySelectorAll('.badge');
        notificationBadges.forEach(badge => {
            if (badge.textContent > 0) {
                badge.classList.add('pulse');
            }
        });

        // Add pulse animation
        const style = document.createElement('style');
        style.textContent = `
            .badge.pulse {
                animation: badgePulse 2s infinite;
            }

            @keyframes badgePulse {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.1); }
            }
        `;
        document.head.appendChild(style);

        // Update user status
        function updateUserStatus() {
            const statusIndicator = document.querySelector('.status-indicator');
            if (statusIndicator) {
                // You could implement actual status logic here
                // For now, we'll just keep it as online
                statusIndicator.classList.remove('offline', 'busy');
                statusIndicator.classList.add('online');
                statusIndicator.innerHTML = '<span class="status-dot"></span> En ligne';
            }
        }

        updateUserStatus();

        // Simulate status changes (for demo)
        setInterval(() => {
            const statusIndicator = document.querySelector('.status-indicator');
            if (statusIndicator && Math.random() > 0.9) { // 10% chance to change
                statusIndicator.classList.toggle('busy');
                if (statusIndicator.classList.contains('busy')) {
                    statusIndicator.innerHTML = '<span class="status-dot"></span> Occupé';
                } else {
                    statusIndicator.innerHTML = '<span class="status-dot"></span> En ligne';
                }
            }
        }, 10000);
    });

    // Export some functions for use elsewhere
    window.navigationHelper = {
        showNotifications: function() {
            // Notification display logic
            console.log('Showing notifications');
        },

        search: function(query) {
            // Search logic
            console.log('Searching for:', query);
        },

        toggleDarkMode: function() {
            document.getElementById('darkModeToggle').click();
        }
    };
</script>
