<!-- Sidebar -->
<aside class="sidebar-pro d-none d-lg-block">
    <div class="sidebar-content">
        <!-- Logo -->
        <div class="sidebar-header">
            <div class="d-flex align-items-center">
                <div class="logo-icon">
                    <i class="fas fa-building fa-xl text-primary"></i>
                </div>
                <div class="ms-3">
                    <h5 class="mb-0 text-dark fw-bold">GestResa Pro</h5>
                    <small class="text-muted">Gestion Résidentielle</small>
                </div>
            </div>
            <button class="btn btn-link text-dark p-0 sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-chevron-left"></i>
            </button>
        </div>

        <!-- Residence Status -->
        <div class="residence-status">
            <div class="status-header">
                <h6 class="mb-2 text-primary">
                    <i class="fas fa-chart-pie me-2"></i>
                    Vue d'ensemble
                </h6>
            </div>
            <div class="status-grid">
                <div class="status-item">
                    <div class="status-indicator bg-success"></div>
                    <div class="status-info">
                        <span class="status-value">{{ \App\Models\Residence::count() }}</span>
                        <small class="status-label">Résidences</small>
                    </div>
                </div>
                <div class="status-item">
                    <div class="status-indicator bg-info"></div>
                    <div class="status-info">
                        <span class="status-value">{{ \App\Models\Logement::count() }}</span>
                        <small class="status-label">Logements</small>
                    </div>
                </div>
                <div class="status-item">
                    <div class="status-indicator bg-warning"></div>
                    <div class="status-info">
                        <span class="status-value">{{ \App\Models\Logement::where('status', 'libre')->count() }}</span>
                        <small class="status-label">Disponibles</small>
                    </div>
                </div>
                <div class="status-item">
                    <div class="status-indicator bg-danger"></div>
                    <div class="status-info">
                        <span class="status-value">{{ \App\Models\Incident::whereIn('status', ['ouvert', 'en_cours'])->count() }}</span>
                        <small class="status-label">Incidents</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <div class="sidebar-nav">
            <ul class="nav flex-column">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <i class="fas fa-tachometer-alt"></i>
                        </span>
                        <span class="nav-text">Tableau de bord</span>
                        @php
                            $alertCount = \App\Models\Incident::whereIn('status', ['ouvert', 'en_cours'])->count() +
                                          \App\Models\Paiement::where('status', 'en_attente')->count();
                        @endphp
                        @if($alertCount > 0)
                            <span class="nav-badge bg-danger">{{ $alertCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Résidences -->
                <li class="nav-item">
                    <a href="{{ route('admin.residences.index') }}"
                       class="nav-link {{ request()->routeIs('admin.residences.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <i class="fas fa-building"></i>
                        </span>
                        <span class="nav-text">Résidences</span>
                        <span class="nav-badge bg-primary">{{ \App\Models\Residence::count() }}</span>
                    </a>
                </li>

                <!-- Logements -->
                <li class="nav-item">
                    <a href="{{ route('admin.logements.index') }}"
                       class="nav-link {{ request()->routeIs('admin.logements.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <i class="fas fa-home"></i>
                        </span>
                        <span class="nav-text">Logements</span>
                        <span class="nav-badge bg-info">{{ \App\Models\Logement::count() }}</span>
                    </a>
                </li>

                <!-- Séjours -->
                <li class="nav-item">
                    <a href="{{ route('admin.sejours.index') }}"
                       class="nav-link {{ request()->routeIs('admin.sejours.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </span>
                        <span class="nav-text">Séjours</span>
                        @php
                            $activeStays = \App\Models\Sejour::where('status', 'actif')->count();
                        @endphp
                        @if($activeStays > 0)
                            <span class="nav-badge bg-success">{{ $activeStays }}</span>
                        @endif
                    </a>
                </li>

                <!-- Paiements -->
                <li class="nav-item">
                    <a href="{{ route('admin.paiements.index') }}"
                       class="nav-link {{ request()->routeIs('admin.paiements.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <i class="fas fa-credit-card"></i>
                        </span>
                        <span class="nav-text">Paiements</span>
                        @php
                            $pendingPayments = \App\Models\Paiement::where('status', 'en_attente')->count();
                        @endphp
                        @if($pendingPayments > 0)
                            <span class="nav-badge bg-warning">{{ $pendingPayments }}</span>
                        @endif
                    </a>
                </li>

                <!-- Dépenses -->
                <li class="nav-item">
                    <a href="{{ route('admin.depenses.index') }}"
                       class="nav-link {{ request()->routeIs('admin.depenses.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <i class="fas fa-receipt"></i>
                        </span>
                        <span class="nav-text">Dépenses</span>
                    </a>
                </li>

                <!-- Incidents -->
                <li class="nav-item">
                    <a href="{{ route('admin.incidents.index') }}"
                       class="nav-link {{ request()->routeIs('admin.incidents.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </span>
                        <span class="nav-text">Incidents</span>
                        @php
                            $pendingIncidents = \App\Models\Incident::whereIn('status', ['ouvert', 'en_cours'])->count();
                        @endphp
                        @if($pendingIncidents > 0)
                            <span class="nav-badge bg-danger">{{ $pendingIncidents }}</span>
                        @endif
                    </a>
                </li>

                <!-- Clients -->
                <li class="nav-item">
                    <a href="{{ route('admin.clients.index') }}"
                       class="nav-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <i class="fas fa-users"></i>
                        </span>
                        <span class="nav-text">Clients</span>
                    </a>
                </li>

                <!-- Rapports -->
                <li class="nav-item">
                    <a href="{{ route('admin.rapports.index') }}"
                       class="nav-link {{ request()->routeIs('admin.rapports.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <i class="fas fa-chart-bar"></i>
                        </span>
                        <span class="nav-text">Rapports</span>
                    </a>
                </li>


            </ul>
        </div>

        <!-- Quick Actions -->
        <div class="sidebar-actions">
            <h6 class="text-muted mb-3">Actions Rapides</h6>
            <div class="actions-grid">
                <a href="{{ route('admin.sejours.create') }}" class="action-btn btn-primary">
                    <i class="fas fa-plus"></i>
                    <span>Nouveau séjour</span>
                </a>
                <a href="{{ route('admin.paiements.create') }}" class="action-btn btn-success">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Paiement</span>
                </a>
                <a href="{{ route('admin.incidents.create') }}" class="action-btn btn-warning">
                    <i class="fas fa-exclamation"></i>
                    <span>Incident</span>
                </a>
                <a href="{{ route('admin.depenses.create') }}" class="action-btn btn-info">
                    <i class="fas fa-receipt"></i>
                    <span>Dépense</span>
                </a>
            </div>
        </div>

        <!-- User Profile -->
        <div class="sidebar-profile">
            <div class="profile-info">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="profile-details">
                    <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                    <small class="text-muted">Administrateur</small>
                </div>
                <div class="profile-actions">
                    <a href="{{ route('profile.edit') }}" class="btn btn-link p-0">
                        <i class="fas fa-cog"></i>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 text-danger">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</aside>

<!-- Mobile Sidebar Toggle -->
<button class="btn btn-primary d-lg-none mobile-sidebar-toggle" onclick="toggleMobileSidebar()">
    <i class="fas fa-bars"></i>
</button>

<style>
    /* Base Sidebar Styles */
    .sidebar-pro {
        position: fixed;
        top: 0;
        left: 0;
        width: 280px;
        height: 100vh;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        z-index: 1050;
        transition: all 0.3s ease;
        box-shadow: 4px 0 20px rgba(0, 0, 0, 0.08);
        border-right: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .sidebar-content {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 0;
    }

    /* Sidebar Header */
    .sidebar-header {
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: white;
    }

    .logo-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #1a56db, #3b82f6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .sidebar-toggle {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .sidebar-toggle:hover {
        background: #f1f5f9;
    }

    /* Residence Status */
    .residence-status {
        padding: 1.25rem;
        border-bottom: 1px solid #e2e8f0;
        background: white;
    }

    .status-header h6 {
        font-weight: 600;
        color: #1e293b;
    }

    .status-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        margin-top: 0.5rem;
    }

    .status-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.5rem;
        background: #f8fafc;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .status-item:hover {
        background: #f1f5f9;
        transform: translateY(-1px);
    }

    .status-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }

    .status-info {
        flex: 1;
    }

    .status-value {
        display: block;
        font-weight: 700;
        color: #1e293b;
        font-size: 1.125rem;
        line-height: 1;
    }

    .status-label {
        display: block;
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.125rem;
    }

    /* Navigation */
    .sidebar-nav {
        flex: 1;
        padding: 1rem;
        overflow-y: auto;
    }

    .sidebar-nav::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar-nav::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar-nav::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .nav-item {
        margin-bottom: 0.25rem;
    }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 0.75rem 1rem;
        color: #475569;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.2s ease;
        position: relative;
    }

    .nav-link:hover {
        background: #f1f5f9;
        color: #1e293b;
        padding-left: 1.25rem;
    }

    .nav-link.active {
        background: linear-gradient(135deg, rgba(26, 86, 219, 0.1), rgba(59, 130, 246, 0.05));
        color: #1a56db;
        font-weight: 500;
    }

    .nav-link.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 3px;
        height: 60%;
        background: linear-gradient(to bottom, #1a56db, #3b82f6);
        border-radius: 0 4px 4px 0;
    }

    .nav-icon {
        width: 20px;
        text-align: center;
        margin-right: 0.75rem;
        font-size: 1rem;
    }

    .nav-text {
        flex: 1;
        font-size: 0.875rem;
    }

    .nav-badge {
        font-size: 0.7rem;
        padding: 0.15rem 0.5rem;
        border-radius: 10px;
        font-weight: 600;
        min-width: 20px;
        text-align: center;
    }

    /* Quick Actions */
    .sidebar-actions {
        padding: 1.25rem;
        border-top: 1px solid #e2e8f0;
        background: white;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem;
    }

    .action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 0.75rem;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.75rem;
        font-weight: 500;
        transition: all 0.2s ease;
        border: none;
        color: white;
    }

    .action-btn i {
        font-size: 1rem;
        margin-bottom: 0.25rem;
    }

    .action-btn.btn-primary { background: linear-gradient(135deg, #1a56db, #3b82f6); }
    .action-btn.btn-success { background: linear-gradient(135deg, #059669, #10b981); }
    .action-btn.btn-warning { background: linear-gradient(135deg, #d97706, #f59e0b); }
    .action-btn.btn-info { background: linear-gradient(135deg, #0e7490, #06b6d4); }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    /* User Profile */
    .sidebar-profile {
        padding: 1rem;
        border-top: 1px solid #e2e8f0;
        background: white;
    }

    .profile-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #1a56db, #3b82f6);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .profile-details {
        flex: 1;
    }

    .profile-details h6 {
        font-size: 0.875rem;
        font-weight: 600;
        margin: 0;
        color: #1e293b;
    }

    .profile-details small {
        font-size: 0.75rem;
        color: #64748b;
    }

    .profile-actions {
        display: flex;
        gap: 0.5rem;
    }

    .profile-actions .btn-link {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .profile-actions .btn-link:hover {
        background: #f1f5f9;
    }

    /* Mobile Sidebar Toggle */
    .mobile-sidebar-toggle {
        position: fixed;
        top: 1rem;
        left: 1rem;
        z-index: 1040;
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(26, 86, 219, 0.2);
    }

    /* Collapsed State */
    .sidebar-pro.collapsed {
        width: 80px;
    }

    .sidebar-pro.collapsed .sidebar-header,
    .sidebar-pro.collapsed .residence-status,
    .sidebar-pro.collapsed .sidebar-actions,
    .sidebar-pro.collapsed .sidebar-profile {
        display: none;
    }

    .sidebar-pro.collapsed .nav-text,
    .sidebar-pro.collapsed .nav-badge {
        display: none;
    }

    .sidebar-pro.collapsed .nav-link {
        justify-content: center;
        padding: 0.75rem;
    }

    .sidebar-pro.collapsed .nav-link.active::before {
        width: 2px;
        height: 40%;
    }

    /* Mobile Sidebar */
    @media (max-width: 992px) {
        .sidebar-pro {
            transform: translateX(-100%);
            width: 320px;
        }

        .sidebar-pro.show {
            transform: translateX(0);
            box-shadow: 20px 0 40px rgba(0, 0, 0, 0.2);
        }

        .mobile-sidebar-toggle {
            display: flex;
        }
    }

    @media (min-width: 993px) {
        .mobile-sidebar-toggle {
            display: none;
        }
    }

    /* Dark Mode */
    @media (prefers-color-scheme: dark) {
        .sidebar-pro {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            border-color: #334155;
        }

        .sidebar-header,
        .residence-status,
        .sidebar-actions,
        .sidebar-profile {
            background: #1e293b;
            border-color: #334155;
        }

        .logo-icon {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        }

        .status-header h6 {
            color: #e2e8f0;
        }

        .status-item {
            background: #0f172a;
        }

        .status-item:hover {
            background: #1e293b;
        }

        .status-value {
            color: #e2e8f0;
        }

        .status-label {
            color: #94a3b8;
        }

        .nav-link {
            color: #cbd5e1;
        }

        .nav-link:hover {
            background: #0f172a;
            color: #e2e8f0;
        }

        .nav-link.active {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(139, 92, 246, 0.1));
            color: #60a5fa;
        }

        .profile-details h6 {
            color: #e2e8f0;
        }

        .profile-details small {
            color: #94a3b8;
        }

        .profile-actions .btn-link:hover {
            background: #0f172a;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: #475569;
        }
    }
</style>

<script>
    function toggleSidebar() {
        const sidebar = document.querySelector('.sidebar-pro');
        if (sidebar) {
            sidebar.classList.toggle('collapsed');
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        }
    }

    function toggleMobileSidebar() {
        const sidebar = document.querySelector('.sidebar-pro');
        if (sidebar) {
            sidebar.classList.toggle('show');
            document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
        }
    }

    // Load sidebar state
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.querySelector('.sidebar-pro');
        if (sidebar && localStorage.getItem('sidebarCollapsed') === 'true') {
            sidebar.classList.add('collapsed');
        }

        // Close mobile sidebar when clicking outside
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar-pro');
            const toggleBtn = document.querySelector('.mobile-sidebar-toggle');

            if (window.innerWidth < 992 && sidebar && sidebar.classList.contains('show')) {
                if (!sidebar.contains(event.target) &&
                    !(toggleBtn && toggleBtn.contains(event.target))) {
                    sidebar.classList.remove('show');
                    document.body.style.overflow = '';
                }
            }
        });
    });
</script>
