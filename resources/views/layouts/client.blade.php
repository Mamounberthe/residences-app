<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'GestResa - Espace Client')</title>

    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#1a56db">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="GestResa">
    <meta name="application-name" content="GestResa">
    <meta name="msapplication-TileColor" content="#1a56db">
    <meta name="msapplication-config" content="{{ asset('browserconfig.xml') }}">
    
    <!-- PWA Manifest -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #1a56db;
            --primary-dark: #1e40af;
            --primary-light: #3b82f6;
            --secondary: #1e293b;
            --accent: #0e7490;
            --success: #059669;
            --success-light: #10b981;
            --info: #06b6d4;
            --warning: #d97706;
            --warning-light: #f59e0b;
            --danger: #dc2626;
            --danger-light: #ef4444;
            --dark: #0f172a;
            --light: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            --sidebar-width: 280px;
            --sidebar-collapsed: 90px;
            --header-height: 75px;
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --transition-normal: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-fast: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            --shadow-sm: 0 2px 8px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 8px 24px rgba(15, 23, 42, 0.08);
            --shadow-lg: 0 16px 48px rgba(15, 23, 42, 0.12);
            --shadow-xl: 0 24px 64px rgba(15, 23, 42, 0.16);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            color: #334155;
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Client Sidebar */
        .client-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            z-index: 1100;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.1);
            transition: transform var(--transition-normal);
        }

        .client-sidebar.collapsed {
            transform: translateX(-100%);
        }

        .client-sidebar .logo-container {
            padding: 1.75rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .client-sidebar .logo-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: white;
            font-weight: 700;
            font-size: 1.25rem;
        }

        .client-sidebar .nav-wrapper {
            padding: 1.5rem 1rem;
            flex: 1;
            overflow-y: auto;
        }

        .client-sidebar .nav-item {
            margin-bottom: 0.5rem;
        }

        .client-sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-radius: var(--radius-md);
            transition: var(--transition-normal);
            font-weight: 500;
        }

        .client-sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(4px);
        }

        .client-sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-left: 3px solid white;
        }

        /* Client Header */
        .client-header {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--header-height);
            background: white;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 1000;
            transition: left var(--transition-normal);
        }

        .client-header.expanded {
            left: 0;
        }

        .client-header .page-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--secondary);
        }

        .client-header .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* Main Content */
        .client-main {
            margin-left: var(--sidebar-width);
            padding-top: var(--header-height);
            min-height: 100vh;
            transition: margin-left var(--transition-normal);
        }

        .client-main.expanded {
            margin-left: 0;
        }

        .client-content {
            padding: 2rem;
        }

        /* Mobile Toggle */
        .sidebar-toggle {
            display: none;
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: var(--radius-sm);
            cursor: pointer;
        }

        @media (max-width: 992px) {
            .client-sidebar {
                transform: translateX(-100%);
            }

            .client-sidebar.show {
                transform: translateX(0);
            }

            .client-header {
                left: 0;
            }

            .client-main {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: block;
            }
        }
    </style>
</head>
<body>
    @auth
        <!-- CLIENT LAYOUT -->
        <div class="d-flex h-100">
            <!-- Client Sidebar -->
            <aside class="client-sidebar" id="clientSidebar">
                <div class="logo-container">
                    <a href="{{ route('client.dashboard') }}" class="logo-link">
                        <i class="fas fa-home fa-lg"></i>
                        <span>GestResa</span>
                    </a>
                </div>

                <nav class="nav-wrapper">
                    <div class="nav-item">
                        <a href="{{ route('client.dashboard') }}" class="nav-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Tableau de bord</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('client.logements.index') }}" class="nav-link {{ request()->routeIs('client.logements.*') ? 'active' : '' }}">
                            <i class="fas fa-building"></i>
                            <span>Mes logements</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('client.contrats.index') }}" class="nav-link {{ request()->routeIs('client.contrats.*') ? 'active' : '' }}">
                            <i class="fas fa-file-contract"></i>
                            <span>Mes contrats</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('client.paiements.index') }}" class="nav-link {{ request()->routeIs('client.paiements.*') ? 'active' : '' }}">
                            <i class="fas fa-credit-card"></i>
                            <span>Mes paiements</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('client.recus.index') }}" class="nav-link {{ request()->routeIs('client.recus.*') ? 'active' : '' }}">
                            <i class="fas fa-receipt"></i>
                            <span>Mes reçus</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('client.incidents.index') }}" class="nav-link {{ request()->routeIs('client.incidents.*') ? 'active' : '' }}">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>Mes incidents</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('profile.index') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <i class="fas fa-user"></i>
                            <span>Mon profil</span>
                        </a>
                    </div>
                </nav>
            </aside>

            <!-- Main Content -->
            <main class="client-main" id="clientMain">
                <!-- Client Header -->
                <header class="client-header" id="clientHeader">
                    <button class="sidebar-toggle" onclick="toggleClientSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>

                    <div class="page-title">
                        @yield('page-title', 'Tableau de bord')
                    </div>

                    <div class="user-menu">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-2"></i>
                                {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.index') }}">
                                        <i class="fas fa-user me-2"></i>
                                        Mon profil
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.settings') }}">
                                        <i class="fas fa-cog me-2"></i>
                                        Paramètres
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>
                                            Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <div class="client-content">
                    @yield('content')
                </div>
            </main>
        </div>
    @else
        <!-- GUEST LAYOUT -->
        @yield('content')
    @endauth

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Client Sidebar Management
        function toggleClientSidebar() {
            const sidebar = document.getElementById('clientSidebar');
            const main = document.getElementById('clientMain');
            const header = document.getElementById('clientHeader');

            sidebar.classList.toggle('show');
            main.classList.toggle('expanded');
            header.classList.toggle('expanded');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('clientSidebar');
            const toggle = document.querySelector('.sidebar-toggle');
            
            if (window.innerWidth <= 992 && 
                !sidebar.contains(event.target) && 
                !toggle.contains(event.target)) {
                sidebar.classList.remove('show');
                document.getElementById('clientMain').classList.remove('expanded');
                document.getElementById('clientHeader').classList.remove('expanded');
            }
        });

        // Prevent form resubmission on refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>

    @stack('scripts')
</body>
</html>
