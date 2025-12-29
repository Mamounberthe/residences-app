<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'GestResa - Gestion Immobilière Professionnelle')</title>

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
            --sidebar-width: 280px;
            --sidebar-collapsed: 90px;
            --header-height: 75px;
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --shadow-sm: 0 2px 8px rgba(15, 23, 42, 0.06);
            --shadow-md: 0 6px 20px rgba(15, 23, 42, 0.08);
            --shadow-lg: 0 12px 40px rgba(15, 23, 42, 0.12);
            --transition-fast: 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-normal: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-slow: 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ===== BASE STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            color: #334155;
            line-height: 1.6;
            min-height: 100vh;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ===== GLASS EFFECTS ===== */
        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .glass-dark {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .glass-enhanced {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.92), rgba(255, 255, 255, 0.85));
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
        }

        /* ===== SIDEBAR PRO ===== */
        .sidebar-pro {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--dark) 0%, #1e293b 100%);
            z-index: 1100;
            transition: all var(--transition-normal);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-pro.collapsed {
            width: var(--sidebar-collapsed);
        }

        .sidebar-pro.collapsed .logo-text,
        .sidebar-pro.collapsed .nav-text,
        .sidebar-pro.collapsed .user-details,
        .sidebar-pro.collapsed .residence-status,
        .sidebar-pro.collapsed .nav-badge {
            opacity: 0;
            width: 0;
            overflow: hidden;
            position: absolute;
        }

        .sidebar-pro .logo-container {
            padding: 1.75rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: var(--header-height);
            position: relative;
        }

        .logo-gradient {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.4rem;
        }

        .logo-icon {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            width: 40px;
            height: 40px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .logo-text {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            white-space: nowrap;
            transition: opacity var(--transition-normal);
        }

        .sidebar-pro .nav-wrapper {
            padding: 1.5rem 1rem;
            height: calc(100vh - var(--header-height) - 180px);
            overflow-y: auto;
        }

        .sidebar-pro .nav-wrapper::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-pro .nav-wrapper::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar-pro .nav-wrapper::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 2px;
        }

        .sidebar-pro .nav-item {
            margin-bottom: 0.375rem;
            position: relative;
        }

        .sidebar-pro .nav-link {
            display: flex;
            align-items: center;
            padding: 0.875rem 1rem;
            color: rgba(255, 255, 255, 0.75);
            border-radius: var(--radius-md);
            text-decoration: none;
            transition: all var(--transition-fast);
            gap: 0.875rem;
            position: relative;
            overflow: hidden;
            white-space: nowrap;
        }

        .sidebar-pro .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(to bottom, var(--primary-light), #8b5cf6);
            transform: translateX(-100%);
            transition: transform var(--transition-normal);
            border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
        }

        .sidebar-pro .nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: white;
            padding-left: 1.25rem;
        }

        .sidebar-pro .nav-link:hover::before {
            transform: translateX(0);
        }

        .sidebar-pro .nav-link.active {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.25), rgba(139, 92, 246, 0.2));
            color: white;
            box-shadow: 0 4px 16px rgba(59, 130, 246, 0.2);
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .sidebar-pro .nav-link.active::before {
            transform: translateX(0);
        }

        .nav-icon {
            font-size: 1.1rem;
            min-width: 24px;
            text-align: center;
            flex-shrink: 0;
        }

        .nav-text {
            transition: opacity var(--transition-normal);
            white-space: nowrap;
        }

        .nav-badge {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.7rem;
            padding: 0.2rem 0.5rem;
            border-radius: 20px;
            font-weight: 600;
            transition: opacity var(--transition-normal);
        }

        /* Residence Status in Sidebar */
        .residence-status {
            padding: 1rem;
            margin: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: var(--radius-md);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: opacity var(--transition-normal);
        }

        .status-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .status-item:last-child {
            margin-bottom: 0;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* ===== MAIN LAYOUT ===== */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left var(--transition-normal);
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            position: relative;
        }

        .main-wrapper.expanded {
            margin-left: var(--sidebar-collapsed);
        }

        /* ===== HEADER PRO ===== */
        .header-pro {
            position: sticky;
            top: 0;
            height: var(--header-height);
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            z-index: 1050;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
        }

        .page-title-pro h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }

        .page-title-pro small {
            font-size: 0.875rem;
            color: #64748b;
            font-weight: 400;
        }

        .search-pro {
            position: relative;
            width: 320px;
        }

        .search-pro input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 3rem;
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-md);
            background: white;
            font-size: 0.875rem;
            transition: all var(--transition-fast);
            box-shadow: var(--shadow-sm);
        }

        .search-pro input:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15), var(--shadow-sm);
        }

        .search-pro i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary);
            z-index: 1;
        }

        /* ===== CARD SYSTEM ===== */
        .card-pro {
            background: white;
            border: none;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            transition: all var(--transition-normal);
            overflow: hidden;
            position: relative;
        }

        .card-pro:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .card-pro::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), #8b5cf6);
            opacity: 0;
            transition: opacity var(--transition-normal);
        }

        .card-pro:hover::before {
            opacity: 1;
        }

        /* ===== BUTTONS PRO ===== */
        .btn-pro {
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius-md);
            font-weight: 600;
            transition: all var(--transition-fast);
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn-pro::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-pro:hover::before {
            left: 100%;
        }

        .btn-gradient {
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            color: white;
            border: none;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
            color: white;
        }

        /* ===== USER AVATARS ===== */
        .user-avatar-mini {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .user-avatar-sm {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-sm);
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        /* ===== BREADCRUMB ===== */
        .breadcrumb {
            background: transparent;
            padding: 0.75rem 0;
            margin-bottom: 1.5rem;
        }

        .breadcrumb-item a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: color var(--transition-fast);
        }

        .breadcrumb-item a:hover {
            color: var(--primary-dark);
        }

        .breadcrumb-item.active {
            color: #64748b;
            font-weight: 500;
        }

        /* ===== ALERTS ===== */
        .alert {
            border: none;
            border-radius: var(--radius-md);
            padding: 1rem 1.25rem;
            box-shadow: var(--shadow-sm);
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0.05));
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: #065f46;
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(239, 68, 68, 0.05));
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #991b1b;
        }

        /* ===== DROPDOWN MENUS ===== */
        .dropdown-menu {
            border: none;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-lg);
            padding: 0.5rem;
            border: 1px solid var(--gray-200);
        }

        .dropdown-item {
            padding: 0.625rem 1rem;
            border-radius: var(--radius-sm);
            font-weight: 500;
            transition: all var(--transition-fast);
        }

        .dropdown-item:hover {
            background: var(--gray-100);
            transform: translateX(2px);
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse-subtle {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .animate-slide-in-right {
            animation: slideInRight 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .pulse-subtle {
            animation: pulse-subtle 2s ease-in-out infinite;
        }

        /* ===== LOADING STATES ===== */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s ease-in-out infinite;
            border-radius: var(--radius-sm);
        }

        .skeleton-enhanced {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s ease-in-out infinite;
            border-radius: var(--radius-sm);
        }

        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1200px) {
            .search-pro {
                width: 280px;
            }
        }

        @media (max-width: 992px) {
            .sidebar-pro {
                transform: translateX(-100%);
                width: 100%;
                max-width: 320px;
            }

            .sidebar-pro.show {
                transform: translateX(0);
                box-shadow: 20px 0 40px rgba(0, 0, 0, 0.25);
            }

            .main-wrapper {
                margin-left: 0 !important;
                width: 100%;
            }

            .header-pro {
                padding: 0 1rem;
            }

            .search-pro {
                display: none;
            }

            .page-title-pro h1 {
                font-size: 1.35rem;
            }

            .kpi-number {
                font-size: 1.75rem;
            }
        }

        @media (max-width: 768px) {
            .page-title-pro h1 {
                font-size: 1.25rem;
            }

            .header-pro {
                padding: 0 0.75rem;
            }

            .btn-gradient {
                padding: 0.625rem 1rem;
                font-size: 0.875rem;
            }
        }

        @media (max-width: 576px) {
            .main-wrapper {
                padding: 1rem;
            }

            .card-pro {
                border-radius: var(--radius-md);
            }

            .kpi-card {
                padding: 1rem;
            }
        }

        /* ===== DARK MODE READY ===== */
        @media (prefers-color-scheme: dark) {
            :root {
                --primary: #3b82f6;
                --secondary: #1e293b;
                --light: #0f172a;
                --glass-white: rgba(30, 41, 59, 0.85);
                --gray-100: #1e293b;
                --gray-200: #334155;
            }

            body {
                background: #0f172a;
                color: #e2e8f0;
            }

            .main-wrapper {
                background: #0f172a;
            }

            .card-pro {
                background: #1e293b;
                border-color: #334155;
            }

            .header-pro {
                background: rgba(30, 41, 59, 0.95);
                border-color: #334155;
            }

            .page-title-pro h1 {
                background: linear-gradient(135deg, #60a5fa, #a78bfa);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .search-pro input {
                background: #1e293b;
                border-color: #475569;
                color: #e2e8f0;
            }

            .search-pro input::placeholder {
                color: #94a3b8;
            }

            .dropdown-menu {
                background: #1e293b;
                border-color: #475569;
            }

            .dropdown-item {
                color: #e2e8f0;
            }

            .dropdown-item:hover {
                background: #334155;
            }

            .alert-success {
                background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.1));
                border-color: rgba(16, 185, 129, 0.3);
                color: #a7f3d0;
            }

            .alert-danger {
                background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.1));
                border-color: rgba(239, 68, 68, 0.3);
                color: #fecaca;
            }
        }
    </style>
</head>
<body class="h-100">
    @auth
        <!-- AUTHENTICATED PRO LAYOUT -->
        <div class="d-flex h-100">
            <!-- Pro Sidebar -->
            <aside class="sidebar-pro" id="sidebarPro">
                <div class="logo-container">
                    <a href="{{ route('admin.dashboard') }}" class="logo-gradient">
                        <div class="logo-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <span class="logo-text">GestaResi</span>
                    </a>
                    <button class="btn btn-link text-white p-0 d-none d-lg-block sidebar-toggle" onclick="toggleSidebar()">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                </div>

                <!-- Residence Status -->
                <div class="residence-status">
                    <div class="status-item">
                        <div class="status-dot bg-success"></div>
                        <small>{{ \App\Models\Residence::active()->count() ?? 0 }} résidences actives</small>
                    </div>
                    <div class="status-item">
                        <div class="status-dot bg-warning"></div>
                        <small>{{ \App\Models\Logement::available()->count() ?? 0 }} logements disponibles</small>
                    </div>
                    <div class="status-item">
                        <div class="status-dot bg-info"></div>
                        <small>{{ \App\Models\Sejour::active()->count() ?? 0 }} séjours actifs</small>
                    </div>
                </div>

                <div class="nav-wrapper">
                    <ul class="nav flex-column">
                        @php
                            $currentRoute = request()->route()->getName();
                            $isAdmin = str_starts_with($currentRoute, 'admin.');
                            $isManager = str_starts_with($currentRoute, 'manager.');
                        @endphp

                        <!-- Dashboard -->
                        <li class="nav-item">
                            <a href="{{ $isManager ? route('manager.dashboard') : route('admin.dashboard') }}"
                               class="nav-link {{ str_contains($currentRoute, 'dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <span class="nav-text">Dashboard</span>
                            </a>
                        </li>

                        <!-- Résidences -->
                        @if($isAdmin)
                        <li class="nav-item">
                            <a href="{{ route('admin.residences.index') }}"
                               class="nav-link {{ str_starts_with($currentRoute, 'admin.residences') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-building"></i>
                                <span class="nav-text">Résidences</span>
                                <span class="nav-badge bg-primary">{{ \App\Models\Residence::count() }}</span>
                            </a>
                        </li>
                        @endif

                        <!-- Logements -->
                        <li class="nav-item">
                            <a href="{{ $isManager ? route('manager.logements.index') : route('admin.logements.index') }}"
                               class="nav-link {{ str_contains($currentRoute, 'logements') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-home"></i>
                                <span class="nav-text">Logements</span>
                                <span class="nav-badge bg-info">{{ \App\Models\Logement::count() }}</span>
                            </a>
                        </li>

                        <!-- Séjours -->
                        <li class="nav-item">
                            <a href="{{ $isManager ? route('manager.sejours.index') : route('admin.sejours.index') }}"
                            class="nav-link {{ str_contains($currentRoute, 'sejours') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-calendar-alt"></i>
                                <span class="nav-text">Séjours</span>
                                @php
                                    $activeStaysCount = \App\Models\Sejour::where('status', 'actif')->count();
                                @endphp
                                @if($activeStaysCount > 0)
                                    <span class="nav-badge bg-success">{{ $activeStaysCount }}</span>
                                @endif
                            </a>
                        </li>

                     <!-- Paiements -->
                        <li class="nav-item">
                            <a href="{{ $isManager ? route('manager.paiements.index') : route('admin.paiements.index') }}"
                            class="nav-link {{ str_contains($currentRoute, 'paiements') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-credit-card"></i>
                                <span class="nav-text">Paiements</span>
                                @php
                                    try {
                                        $pendingPayments = \App\Models\Paiement::query();

                                        // Cherche la colonne appropriée
                                        $columns = ['status', 'etat', 'statut', 'state'];
                                        $found = false;

                                        foreach ($columns as $column) {
                                            if (\Illuminate\Support\Facades\Schema::hasColumn('paiements', $column)) {
                                                $pendingPayments = $pendingPayments->where($column, 'en_attente')->count();
                                                $found = true;
                                                break;
                                            }
                                        }

                                        if (!$found) {
                                            $pendingPayments = \App\Models\Paiement::whereDate('created_at', today())->count();
                                        }
                                    } catch (\Exception $e) {
                                        $pendingPayments = 0;
                                    }
                                @endphp
                                @if($pendingPayments > 0)
                                    <span class="nav-badge bg-warning">{{ $pendingPayments }}</span>
                                @endif
                            </a>
                        </li>

                        <!-- Incidents -->
                        <li class="nav-item">
                            <a href="{{ $isManager ? route('manager.incidents.index') : route('admin.incidents.index') }}"
                            class="nav-link {{ str_contains($currentRoute, 'incidents') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-exclamation-triangle"></i>
                                <span class="nav-text">Incidents</span>
                                @php
                                    try {
                                        $pendingIncidents = \App\Models\Incident::whereIn('status', ['ouvert', 'en_cours'])->count();
                                    } catch (\Exception $e) {
                                        $pendingIncidents = 0;
                                    }
                                @endphp
                                @if($pendingIncidents > 0)
                                    <span class="nav-badge bg-danger">{{ $pendingIncidents }}</span>
                                @endif
                            </a>
                        </li>

                        <!-- Dépenses -->
                        @if($isAdmin)
                        <li class="nav-item">
                            <a href="{{ route('admin.depenses.index') }}"
                               class="nav-link {{ str_starts_with($currentRoute, 'admin.depenses') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-receipt"></i>
                                <span class="nav-text">Dépenses</span>
                            </a>
                        </li>
                        @endif

                        <!-- Clients -->
                        <li class="nav-item">
                            <a href="{{ $isManager ? route('manager.clients.index') : route('admin.clients.index') }}"
                               class="nav-link {{ str_contains($currentRoute, 'clients') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <span class="nav-text">Clients</span>
                                @php
                                    try {
                                        $clientsCount = \App\Models\Client::count();
                                    } catch (\Exception $e) {
                                        $clientsCount = 0;
                                    }
                                @endphp
                                @if($clientsCount > 0)
                                    <span class="nav-badge bg-secondary">{{ $clientsCount }}</span>
                                @endif
                            </a>
                        </li>

                        <!-- Rapports -->
                        @if($isAdmin)
                        <li class="nav-item">
                            <a href="{{ route('admin.rapports.index') }}"
                               class="nav-link {{ str_starts_with($currentRoute, 'admin.rapports') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-bar"></i>
                                <span class="nav-text">Rapports</span>
                            </a>
                        </li>
                        @endif

                        <!-- Paramètres -->
                        @if($isAdmin)
                        <li class="nav-item mt-3">
                            <a href="{{ route('admin.settings.index') }}"
                               class="nav-link {{ str_starts_with($currentRoute, 'admin.settings') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-cog"></i>
                                <span class="nav-text">Paramètres</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>

                <!-- User Profile Mini -->
                <div class="position-absolute bottom-0 start-0 end-0 p-3 border-top border-white-10 bg-dark">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar-mini">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <div class="ms-3">
                            <p class="text-white mb-0 small fw-semibold user-name">{{ auth()->user()->name }}</p>
                            <p class="text-white-50 mb-0 small user-role">{{ $isManager ? 'Gestionnaire' : 'Administrateur' }}</p>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="main-wrapper flex-grow-1" id="mainWrapper">
                <!-- Pro Header -->
                <header class="header-pro glass">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-link text-dark p-0 d-lg-none sidebar-toggle" onclick="toggleMobileSidebar()">
                            <i class="fas fa-bars fa-lg"></i>
                        </button>
                        <div class="page-title-pro">
                            <h1>@yield('page-title', '')</h1>
                            <small>@yield('page-subtitle', 'Tableau de bord professionnel')</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <!-- Search -->
                        <div class="search-pro d-none d-md-block">
                            <i class="fas fa-search"></i>
                            <input type="text" class="form-control" placeholder="Rechercher une résidence, client, séjour...">
                        </div>

                        <!-- Notifications -->
                        <div class="dropdown">
                            <button class="btn btn-link text-dark position-relative p-2 notification-btn" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-bell fa-lg"></i>
                                @php
                                    $notifCount = (\App\Models\Incident::pending()->count() ?? 0) +
                                                  (\App\Models\Paiement::pending()->count() ?? 0);
                                @endphp
                                @if($notifCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger pulse-subtle">
                                        {{ $notifCount }}
                                    </span>
                                @endif
                            </button>
                            <div class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="min-width: 360px;">
                                <div class="p-3 border-bottom">
                                    <h6 class="mb-0">Notifications</h6>
                                    <small class="text-muted">{{ $notifCount > 0 ? $notifCount . ' non lues' : 'Aucune notification' }}</small>
                                </div>
                                <div class="notifications-list" style="max-height: 400px; overflow-y: auto;">
                                    @php
                                        $recentNotifications = \App\Models\Notification::latest()->take(5)->get();
                                    @endphp
                                    @if($recentNotifications->count() > 0)
                                        @foreach($recentNotifications as $notification)
                                        <a href="{{ $notification->link ?? '#' }}" class="dropdown-item notification-item">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0">
                                                    <i class="fas fa-{{ $notification->icon ?? 'bell' }} text-primary"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <p class="mb-1 fw-semibold">{{ $notification->title }}</p>
                                                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                                </div>
                                                @if(!$notification->read_at)
                                                <div class="flex-shrink-0">
                                                    <span class="badge bg-primary">Nouveau</span>
                                                </div>
                                                @endif
                                            </div>
                                        </a>
                                        @endforeach
                                    @else
                                        <div class="p-3 text-center">
                                            <i class="fas fa-bell-slash fa-2x text-muted mb-3"></i>
                                            <p class="text-muted mb-0">Aucune notification</p>
                                        </div>
                                    @endif
                                </div>
                                @if($recentNotifications->count() > 0)
                                <div class="p-2 border-top text-center">
                                    <a href="{{ route('admin.notifications.index') }}" class="btn btn-sm btn-outline-primary w-100">
                                        Voir toutes les notifications
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- User Menu -->
                        <div class="dropdown">
                            <button class="btn btn-link text-dark d-flex align-items-center gap-2 p-2 user-menu-btn"
                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-avatar-sm">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </div>
                                <div class="d-none d-md-block">
                                    <p class="mb-0 fw-semibold small">{{ auth()->user()->name }}</p>
                                    <p class="mb-0 text-muted x-small">{{ $isManager ? 'Gestionnaire' : 'Administrateur' }}</p>
                                </div>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fas fa-user me-2"></i>Mon profil
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.settings') }}">
                                    <i class="fas fa-cog me-2"></i>Paramètres
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('password.request') }}">
                                    <i class="fas fa-key me-2"></i>Mot de passe
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </header>

                <!-- Main Content -->
                <main class="p-4 animate-fade-in-up">
                    <!-- Breadcrumb -->
                    <nav class="mb-4">
                        <ol class="breadcrumb bg-transparent p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ $isManager ? route('manager.dashboard') : route('admin.dashboard') }}"
                                   class="text-decoration-none">
                                    <i class="fas fa-home"></i>
                                </a>
                            </li>
                            @yield('breadcrumb')
                        </ol>
                    </nav>

                    <!-- Flash Messages -->
                    @if(session('success') || session('error') || $errors->any())
                    <div class="mb-4 animate-slide-in-right">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    </div>
                    @endif

                    <!-- Page Content -->
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <!-- PUBLIC/GUEST LAYOUT -->
        <div class="public-wrapper">
            @include('layouts.navigation-public')

            <main class="public-main">
                @yield('content')
            </main>

            @include('layouts.footer-public')
        </div>
    @endauth

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Sidebar Management
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebarPro');
            const mainWrapper = document.getElementById('mainWrapper');

            if (sidebar && mainWrapper) {
                sidebar.classList.toggle('collapsed');
                mainWrapper.classList.toggle('expanded');
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            }
        }

        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebarPro');
            if (sidebar) {
                sidebar.classList.toggle('show');
                document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
            }
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            // Load sidebar state
            const sidebar = document.getElementById('sidebarPro');
            const mainWrapper = document.getElementById('mainWrapper');

            if (sidebar && mainWrapper) {
                const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                if (isCollapsed) {
                    sidebar.classList.add('collapsed');
                    mainWrapper.classList.add('expanded');
                }
            }

            // Auto-dismiss alerts
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    bsAlert.close();
                }, 5000);
            });

            // Close sidebar on mobile when clicking outside
            document.addEventListener('click', function(event) {
                const sidebar = document.getElementById('sidebarPro');
                const isMobile = window.innerWidth < 992;

                if (isMobile && sidebar &&
                    !sidebar.contains(event.target) &&
                    !event.target.closest('.sidebar-toggle')) {
                    sidebar.classList.remove('show');
                    document.body.style.overflow = '';
                }
            });

            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Search functionality
            const searchInput = document.querySelector('.search-pro input');
            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        performSearch(this.value);
                    }
                });
            }

            // Mark notifications as read
            const notificationBtn = document.querySelector('.notification-btn');
            if (notificationBtn) {
                notificationBtn.addEventListener('shown.bs.dropdown', function() {
                    markNotificationsAsRead();
                });
            }
        });

        // Search function
        function performSearch(query) {
            if (query.trim().length < 2) return;

            fetch('/api/search?q=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    console.log('Search results:', data);
                    // Implement search results display
                });
        }

        // Mark notifications as read
        function markNotificationsAsRead() {
            fetch('/api/notifications/mark-as-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
        }

        // Chart initialization helper
        window.initChart = function(canvasId, config) {
            const ctx = document.getElementById(canvasId)?.getContext('2d');
            if (ctx) {
                return new Chart(ctx, {
                    ...config,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        family: "'Inter', sans-serif"
                                    }
                                }
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                backgroundColor: 'rgba(255, 255, 255, 0.95)',
                                titleColor: '#1e293b',
                                bodyColor: '#475569',
                                borderColor: '#e2e8f0',
                                borderWidth: 1,
                                padding: 12,
                                cornerRadius: 8,
                                boxPadding: 6
                            }
                        },
                        interaction: {
                            intersect: false,
                            mode: 'nearest'
                        },
                        scales: {
                            x: {
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)'
                                }
                            },
                            y: {
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)'
                                }
                            }
                        },
                        ...config.options
                    }
                });
            }
        };

        // Real-time updates
        let refreshInterval;
        function startRealTimeUpdates() {
            if (refreshInterval) clearInterval(refreshInterval);

            refreshInterval = setInterval(() => {
                fetch('/api/dashboard/stats')
                    .then(response => response.json())
                    .then(data => updateDashboardStats(data))
                    .catch(err => console.error('Failed to update stats:', err));
            }, 30000); // Update every 30 seconds
        }

        function updateDashboardStats(data) {
            // Update metric values
            document.querySelectorAll('.metric-value').forEach(el => {
                const metric = el.closest('.metric-col').querySelector('small').textContent;
                if (data[metric]) {
                    el.textContent = data[metric];
                }
            });
        }

        // Start real-time updates when page loads
        if (window.location.pathname.includes('dashboard')) {
            document.addEventListener('DOMContentLoaded', startRealTimeUpdates);
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + K for search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                const searchInput = document.querySelector('.search-pro input');
                if (searchInput) {
                    searchInput.focus();
                }
            }

            // Esc to close sidebar on mobile
            if (e.key === 'Escape' && window.innerWidth < 992) {
                const sidebar = document.getElementById('sidebarPro');
                if (sidebar) {
                    sidebar.classList.remove('show');
                    document.body.style.overflow = '';
                }
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
