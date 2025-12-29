<!-- Main Header -->
<header class="main-header">
    <div class="header-container">
        <!-- Left Section -->
        <div class="header-left">
            <!-- Mobile Menu Toggle -->
            <button class="header-toggle d-lg-none" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Page Title & Breadcrumb -->
            <div class="page-header">
                <h1 class="page-title">
                    <i class="fas @yield('page-icon', 'fa-tachometer-alt') me-2"></i>
                    @yield('page-title', 'Tableau de bord')
                </h1>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        @hasSection('breadcrumb')
                            @yield('breadcrumb')
                        @else
                            <li class="breadcrumb-item active">Tableau de bord</li>
                        @endif
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Right Section -->
        <div class="header-right">
            <!-- Search -->
            <div class="header-search">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="Rechercher un logement, client, séjour...">
                    <div class="search-shortcuts">
                        <kbd>⌘</kbd> + <kbd>K</kbd>
                    </div>
                </div>
                <div class="search-results" id="searchResults"></div>
            </div>

            <!-- Header Actions -->
            <div class="header-actions">
                <!-- Quick Stats -->
                <div class="header-stats">
                    <div class="stat-item" data-bs-toggle="tooltip" title="Revenus aujourd'hui">
                        <i class="fas fa-money-bill-wave text-success"></i>
                        <span>{{ number_format($dailyRevenue ?? 0, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="stat-item" data-bs-toggle="tooltip" title="Logements occupés">
                        <i class="fas fa-home text-primary"></i>
                        <span>{{ $occupiedLogements ?? 0 }}/{{ $totalLogements ?? 0 }}</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button class="btn-action btn-refresh" onclick="refreshData()" data-bs-toggle="tooltip" title="Actualiser">
                        <i class="fas fa-sync-alt"></i>
                    </button>

                    <button class="btn-action btn-fullscreen" onclick="toggleFullscreen()" data-bs-toggle="tooltip" title="Plein écran">
                        <i class="fas fa-expand"></i>
                    </button>
                </div>

                <!-- Notifications -->
                <div class="notifications-dropdown dropdown">
                    <button class="btn-action btn-notifications" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-bell"></i>
                        @php
                            $notificationCount = \App\Models\Notification::unread()->count() ?? 0;
                        @endphp
                        @if($notificationCount > 0)
                            <span class="notification-badge">{{ $notificationCount }}</span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-notifications">
                        <div class="dropdown-header">
                            <h6>Notifications</h6>
                            <a href="{{ route('admin.notifications.index') }}" class="btn-link">Voir tout</a>
                        </div>
                        <div class="notifications-list">
                            <!-- Notifications will be dynamically loaded -->
                            <div class="notification-item unread">
                                <div class="notification-icon">
                                    <i class="fas fa-calendar-plus text-primary"></i>
                                </div>
                                <div class="notification-content">
                                    <p>Nouveau séjour programmé</p>
                                    <small>Il y a 5 minutes</small>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-footer">
                            <button class="btn btn-sm btn-outline-primary w-100" onclick="markAllAsRead()">
                                <i class="fas fa-check-double me-1"></i>
                                Tout marquer comme lu
                            </button>
                        </div>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="user-menu dropdown">
                    <button class="user-profile" type="button" data-bs-toggle="dropdown">
                        <div class="user-avatar">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=1a56db&color=fff"
                                 alt="{{ auth()->user()->name }}">
                        </div>
                        <div class="user-info d-none d-lg-block">
                            <span class="user-name">{{ auth()->user()->name }}</span>
                            <span class="user-role">
                                @if(auth()->user()->hasRole('admin'))
                                    Administrateur
                                @elseif(auth()->user()->hasRole('manager'))
                                    Gestionnaire
                                @else
                                    Utilisateur
                                @endif
                            </span>
                        </div>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <div class="dropdown-profile">
                            <div class="user-avatar-lg">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=1a56db&color=fff"
                                     alt="{{ auth()->user()->name }}">
                            </div>
                            <div class="profile-info">
                                <h6>{{ auth()->user()->name }}</h6>
                                <small>{{ auth()->user()->email }}</small>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            <i class="fas fa-user me-2"></i>
                            Mon profil
                        </a>

                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="header-progress" id="headerProgress"></div>
</header>

<style>
    /* Base Header Styles */
    .main-header {
        background: white;
        border-bottom: 1px solid #e2e8f0;
        padding: 0;
        position: sticky;
        top: 0;
        z-index: 1020;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .main-header.scrolled {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .header-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 1.5rem;
        height: 70px;
        max-width: 100%;
    }

    /* Left Section */
    .header-left {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex: 1;
    }

    .header-toggle {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        border: none;
        background: #f8fafc;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .header-toggle:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .page-header {
        flex: 1;
    }

    .page-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        display: flex;
        align-items: center;
    }

    .page-title i {
        font-size: 1.125rem;
        color: var(--primary);
    }

    /* Breadcrumb */
    .breadcrumb {
        background: transparent;
        padding: 0;
        margin: 0.25rem 0 0 0;
    }

    .breadcrumb-item {
        font-size: 0.85rem;
        color: #64748b;
    }

    .breadcrumb-item a {
        color: #64748b;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .breadcrumb-item a:hover {
        color: var(--primary);
    }

    .breadcrumb-item.active {
        color: #1e293b;
        font-weight: 500;
    }

    /* Right Section */
    .header-right {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        flex: 1;
        justify-content: flex-end;
    }

    /* Search */
    .header-search {
        position: relative;
        flex: 1;
        max-width: 400px;
    }

    .search-box {
        position: relative;
        display: flex;
        align-items: center;
    }

    .search-box i {
        position: absolute;
        left: 1rem;
        color: #94a3b8;
        z-index: 2;
    }

    .search-box input {
        width: 100%;
        padding: 0.625rem 1rem 0.625rem 2.75rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9rem;
        background: #f8fafc;
        transition: all 0.3s ease;
        color: #334155;
    }

    .search-box input:focus {
        background: white;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(26, 86, 219, 0.1);
        outline: none;
        padding-right: 3.5rem;
    }

    .search-shortcuts {
        position: absolute;
        right: 0.75rem;
        color: #94a3b8;
        font-size: 0.8rem;
        opacity: 0;
        transform: translateX(10px);
        transition: all 0.3s ease;
        pointer-events: none;
    }

    .search-box input:focus + .search-shortcuts {
        opacity: 1;
        transform: translateX(0);
    }

    kbd {
        background: #e2e8f0;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        padding: 0.125rem 0.25rem;
        font-size: 0.75rem;
        font-family: inherit;
        margin: 0 0.125rem;
    }

    .search-results {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        margin-top: 0.5rem;
        max-height: 400px;
        overflow-y: auto;
        display: none;
        z-index: 1000;
    }

    .search-results.active {
        display: block;
        animation: fadeIn 0.2s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Header Stats */
    .header-stats {
        display: flex;
        gap: 1rem;
        margin-right: 1rem;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.75rem;
        background: #f8fafc;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        color: #475569;
        transition: all 0.2s ease;
    }

    .stat-item:hover {
        background: #e2e8f0;
    }

    .stat-item i {
        font-size: 0.875rem;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn-action {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        border: none;
        background: #f8fafc;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }

    .btn-action:hover {
        background: #e2e8f0;
        color: #1e293b;
        transform: translateY(-2px);
    }

    /* Notifications */
    .notifications-dropdown .dropdown-menu {
        width: 320px;
        max-height: 400px;
        padding: 0;
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        margin-top: 0.5rem;
        overflow: hidden;
    }

    .dropdown-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .dropdown-header h6 {
        margin: 0;
        font-weight: 600;
        color: #1e293b;
    }

    .btn-link {
        font-size: 0.85rem;
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
    }

    .btn-link:hover {
        text-decoration: underline;
    }

    .notifications-list {
        max-height: 300px;
        overflow-y: auto;
    }

    .notification-item {
        display: flex;
        align-items: flex-start;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }

    .notification-item:hover {
        background: #f8fafc;
    }

    .notification-item.unread {
        background: rgba(26, 86, 219, 0.05);
    }

    .notification-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: rgba(26, 86, 219, 0.1);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 0.75rem;
        flex-shrink: 0;
    }

    .notification-content {
        flex: 1;
    }

    .notification-content p {
        margin: 0 0 0.25rem 0;
        font-size: 0.875rem;
        color: #1e293b;
    }

    .notification-content small {
        font-size: 0.75rem;
        color: #94a3b8;
    }

    .dropdown-footer {
        padding: 0.75rem 1.25rem;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #ef4444;
        color: white;
        font-size: 0.7rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        border: 2px solid white;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* User Menu */
    .user-menu .dropdown-menu {
        width: 280px;
        padding: 0;
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        margin-top: 0.5rem;
        overflow: hidden;
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        background: none;
        border: none;
        padding: 0.25rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .user-profile:hover {
        background: #f8fafc;
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid #e2e8f0;
    }

    .user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .user-info {
        text-align: left;
    }

    .user-name {
        display: block;
        font-weight: 600;
        font-size: 0.875rem;
        color: #1e293b;
    }

    .user-role {
        display: block;
        font-size: 0.75rem;
        color: #64748b;
    }

    .user-profile i {
        color: #94a3b8;
        font-size: 0.875rem;
        transition: transform 0.2s ease;
    }

    .dropdown.show .user-profile i {
        transform: rotate(180deg);
    }

    .dropdown-profile {
        display: flex;
        align-items: center;
        padding: 1.25rem;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .user-avatar-lg {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid #e2e8f0;
        margin-right: 0.75rem;
    }

    .user-avatar-lg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-info h6 {
        margin: 0 0 0.25rem 0;
        font-weight: 600;
        color: #1e293b;
    }

    .profile-info small {
        font-size: 0.85rem;
        color: #64748b;
    }

    /* Header Progress */
    .header-progress {
        height: 3px;
        background: linear-gradient(to right, var(--primary), var(--primary-light));
        width: 0%;
        transition: width 0.3s ease;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .header-search {
            max-width: 300px;
        }
    }

    @media (max-width: 992px) {
        .header-container {
            padding: 0 1rem;
        }

        .header-search {
            display: none;
        }

        .header-stats {
            display: none;
        }

        .user-info {
            display: none;
        }

        .page-title {
            font-size: 1.125rem;
        }
    }

    @media (max-width: 576px) {
        .header-container {
            height: 60px;
        }

        .action-buttons {
            display: none;
        }

        .page-title {
            font-size: 1rem;
        }
    }

    /* Dark Mode */
    body.dark-mode .main-header {
        background: #1e293b;
        border-color: #334155;
    }

    body.dark-mode .page-title {
        color: #e2e8f0;
    }

    body.dark-mode .page-title i {
        color: #60a5fa;
    }

    body.dark-mode .breadcrumb-item a {
        color: #94a3b8;
    }

    body.dark-mode .breadcrumb-item.active {
        color: #cbd5e1;
    }

    body.dark-mode .header-toggle {
        background: #0f172a;
        color: #cbd5e1;
    }

    body.dark-mode .header-toggle:hover {
        background: #1e293b;
        color: #e2e8f0;
    }

    body.dark-mode .search-box input {
        background: #0f172a;
        border-color: #475569;
        color: #e2e8f0;
    }

    body.dark-mode .search-box input:focus {
        background: #0f172a;
        border-color: #60a5fa;
    }

    body.dark-mode .btn-action {
        background: #0f172a;
        color: #cbd5e1;
    }

    body.dark-mode .btn-action:hover {
        background: #1e293b;
        color: #e2e8f0;
    }

    body.dark-mode .stat-item {
        background: #0f172a;
        color: #cbd5e1;
    }

    body.dark-mode .stat-item:hover {
        background: #1e293b;
    }

    body.dark-mode .user-profile:hover {
        background: #0f172a;
    }

    body.dark-mode .user-name {
        color: #e2e8f0;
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

    body.dark-mode .notification-item {
        border-color: #334155;
    }

    body.dark-mode .notification-item:hover {
        background: #0f172a;
    }

    body.dark-mode .notification-item.unread {
        background: rgba(59, 130, 246, 0.1);
    }

    body.dark-mode .notification-content p {
        color: #e2e8f0;
    }

    body.dark-mode .dropdown-footer {
        background: #0f172a;
        border-color: #334155;
    }

    body.dark-mode .dropdown-profile {
        background: #0f172a;
        border-color: #334155;
    }

    body.dark-mode .profile-info h6 {
        color: #e2e8f0;
    }

    body.dark-mode .dropdown-item {
        color: #cbd5e1;
    }

    body.dark-mode .dropdown-item:hover {
        background: #0f172a;
        color: #60a5fa;
    }

    body.dark-mode .search-results {
        background: #1e293b;
        border-color: #334155;
    }
</style>

<script>
    // Header functionality
    document.addEventListener('DOMContentLoaded', function() {
        const header = document.querySelector('.main-header');
        const progressBar = document.getElementById('headerProgress');
        const searchInput = document.querySelector('.search-box input');
        const searchResults = document.getElementById('searchResults');

        // Scroll effect
        window.addEventListener('scroll', function() {
            if (window.scrollY > 20) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }

            // Update progress bar
            if (progressBar) {
                const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
                const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const scrolled = (winScroll / height) * 100;
                progressBar.style.width = scrolled + "%";
            }
        });

        // Search functionality
        if (searchInput && searchResults) {
            let searchTimeout;

            searchInput.addEventListener('focus', function() {
                searchResults.classList.add('active');
                loadSearchResults('');
            });

            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);

                searchTimeout = setTimeout(() => {
                    const query = this.value.trim();
                    loadSearchResults(query);
                }, 300);
            });

            // Close search results when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                    searchResults.classList.remove('active');
                }
            });

            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // Ctrl/Cmd + K to focus search
                if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                    e.preventDefault();
                    searchInput.focus();
                }

                // Escape to close search results
                if (e.key === 'Escape' && document.activeElement === searchInput) {
                    searchResults.classList.remove('active');
                    searchInput.blur();
                }
            });
        }

        // Tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Notifications
        const notificationBtn = document.querySelector('.btn-notifications');
        if (notificationBtn) {
            notificationBtn.addEventListener('click', function(e) {
                // Mark as read on click (you would implement actual logic)
                console.log('Fetching notifications...');
            });
        }

        // Refresh button
        const refreshBtn = document.querySelector('.btn-refresh');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', function() {
                this.classList.add('spinning');
                setTimeout(() => {
                    this.classList.remove('spinning');
                    // Add your refresh logic here
                    location.reload();
                }, 1000);
            });
        }

        // Fullscreen toggle
        const fullscreenBtn = document.querySelector('.btn-fullscreen');
        if (fullscreenBtn) {
            fullscreenBtn.addEventListener('click', function() {
                toggleFullscreen();
                const icon = this.querySelector('i');
                if (document.fullscreenElement) {
                    icon.className = 'fas fa-compress';
                } else {
                    icon.className = 'fas fa-expand';
                }
            });
        }

        // Load notifications
        function loadNotifications() {
            // You would implement actual notification loading here
            console.log('Loading notifications...');
        }

        // Load search results
        function loadSearchResults(query) {
            if (searchResults) {
                if (query.length > 2) {
                    // Simulate API call
                    setTimeout(() => {
                        searchResults.innerHTML = `
                            <div class="search-section">
                                <h6>Logements</h6>
                                <a href="#" class="search-result">
                                    <i class="fas fa-home text-primary"></i>
                                    <div>
                                        <strong>Logement A12</strong>
                                        <small>Résidence Belle Vue • Libre</small>
                                    </div>
                                </a>
                            </div>
                            <div class="search-section">
                                <h6>Clients</h6>
                                <a href="#" class="search-result">
                                    <i class="fas fa-user text-success"></i>
                                    <div>
                                        <strong>Jean Dupont</strong>
                                        <small>jean.dupont@email.com</small>
                                    </div>
                                </a>
                            </div>
                        `;
                    }, 200);
                } else {
                    searchResults.innerHTML = `
                        <div class="search-empty">
                            <i class="fas fa-search"></i>
                            <p>Commencez à taper pour rechercher</p>
                        </div>
                    `;
                }
            }
        }

        // Initialize
        loadNotifications();
    });

    // Global functions
    function toggleSidebar() {
        const sidebar = document.querySelector('.sidebar-pro');
        if (sidebar) {
            sidebar.classList.toggle('collapsed');
        }
    }

    function refreshData() {
        // Add your data refresh logic here
        console.log('Refreshing data...');
    }

    function toggleFullscreen() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch(err => {
                console.log(`Error attempting to enable fullscreen: ${err.message}`);
            });
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            }
        }
    }

    function markAllAsRead() {
        // Add your mark all as read logic here
        console.log('Marking all notifications as read...');
        const badge = document.querySelector('.notification-badge');
        if (badge) {
            badge.remove();
        }
    }
</script>
