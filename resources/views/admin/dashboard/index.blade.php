@extends('layouts.app')

@section('title', 'Dashboard Pro - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('page-title', 'Tableau de bord professionnel')
@section('page-subtitle', 'Vue d\'ensemble en temps réel')

@section('content')

<style>


    /* ===== DESIGN SYSTEM ===== */
    :root {
        /* Couleurs primaires - Bleu professionnel */
        --primary-50: #eff6ff;
        --primary-100: #dbeafe;
        --primary-200: #bfdbfe;
        --primary-300: #93c5fd;
        --primary-400: #60a5fa;
        --primary-500: #3b82f6;
        --primary-600: #2563eb;
        --primary-700: #1d4ed8;
        --primary-800: #1e40af;
        --primary-900: #1e3a8a;

        /* Couleurs sémantiques */
        --success: #10b981;
        --success-light: #d1fae5;
        --success-dark: #059669;
        --warning: #f59e0b;
        --warning-light: #fef3c7;
        --warning-dark: #d97706;
        --danger: #ef4444;
        --danger-light: #fee2e2;
        --danger-dark: #dc2626;
        --info: #06b6d4;
        --info-light: #cffafe;
        --info-dark: #0891b2;

        /* Échelle de gris sophistiquée */
        --gray-50: #f8fafc;
        --gray-100: #f1f5f9;
        --gray-200: #e2e8f0;
        --gray-300: #cbd5e1;
        --gray-400: #94a3b8;
        --gray-500: #64748b;
        --gray-600: #475569;
        --gray-700: #334155;
        --gray-800: #1e293b;
        --gray-900: #0f172a;

        /* Surfaces & Background */
        --surface-white: rgba(255, 255, 255, 0.98);
        --surface-card: rgba(255, 255, 255, 0.95);
        --surface-hover: rgba(241, 245, 249, 0.7);
        --surface-dark: rgba(15, 23, 42, 0.95);
        --surface-dark-card: rgba(30, 41, 59, 0.9);

        /* Ombres premium */
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.08);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.15);

        /* Bordures */
        --border-light: 1px solid var(--gray-200);
        --border-dark: 1px solid var(--gray-700);

        /* Transitions */
        --transition-fast: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
        --transition-base: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --transition-slow: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);

        /* Radius */
        --radius-sm: 6px;
        --radius-md: 10px;
        --radius-lg: 14px;
        --radius-xl: 18px;
        --radius-2xl: 24px;

        /* Typographie */
        --font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        --font-mono: 'JetBrains Mono', 'SF Mono', Monaco, 'Cascadia Mono', monospace;
    }

    /* ===== RESET & BASE STYLES ===== */
    body {
        font-family: var(--font-family);
        background-color: var(--gray-50);
        color: var(--gray-800);
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* ===== DASHBOARD HEADER PREMIUM ===== */
    .dashboard-header-premium {
        background: var(--surface-white);
        border: var(--border-light);
        border-radius: var(--radius-xl);
        padding: 24px 32px;
        margin-bottom: 32px;
        box-shadow: var(--shadow-md);
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
    }

    .dashboard-header-premium::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg,
            var(--primary-500),
            var(--primary-600),
            var(--info)
        );
        border-radius: var(--radius-xl) var(--radius-xl) 0 0;
    }

    .dashboard-header-premium .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .dashboard-header-premium .header-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .dashboard-header-premium .header-icon {
        width: 56px;
        height: 56px;
        border-radius: var(--radius-lg);
        background: linear-gradient(135deg, var(--primary-100), var(--primary-50));
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-600);
        border: 1px solid var(--primary-200);
    }

    .dashboard-header-premium .dashboard-title {
        font-size: 1.875rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0;
        line-height: 1.2;
    }

    .dashboard-header-premium .dashboard-subtitle {
        font-size: 0.875rem;
        color: var(--gray-600);
        margin: 4px 0 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dashboard-header-premium .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }

    .dashboard-header-premium .status-dot.online {
        background-color: var(--success);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    .dashboard-header-premium .header-actions {
        display: flex;
        gap: 12px;
    }

    .dashboard-header-premium .btn-icon {
        width: 40px;
        height: 40px;
        border-radius: var(--radius-md);
        border: var(--border-light);
        background: var(--surface-white);
        color: var(--gray-600);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition-fast);
    }

    .dashboard-header-premium .btn-icon:hover {
        background: var(--surface-hover);
        color: var(--primary-600);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .dashboard-header-premium .btn-icon:active {
        transform: translateY(0);
    }

    .dashboard-header-premium .btn-icon i {
        font-size: 1rem;
    }

    .dashboard-header-premium .quick-stats-bar {
        display: flex;
        align-items: center;
        gap: 24px;
        padding-top: 20px;
        border-top: var(--border-light);
    }

    .dashboard-header-premium .quick-stat {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .dashboard-header-premium .stat-label {
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--gray-500);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .dashboard-header-premium .stat-value {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--gray-900);
        font-feature-settings: "tnum";
        font-variant-numeric: tabular-nums;
    }

    .dashboard-header-premium .divider {
        width: 1px;
        height: 24px;
        background: var(--gray-300);
    }

    /* ===== KPI CARDS PREMIUM ===== */
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-bottom: 32px;
    }

    @media (max-width: 1200px) {
        .kpi-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .kpi-grid {
            grid-template-columns: 1fr;
        }
    }

    .kpi-card-premium {
        background: var(--surface-card);
        border: var(--border-light);
        border-radius: var(--radius-xl);
        padding: 24px;
        box-shadow: var(--shadow-md);
        transition: var(--transition-base);
        position: relative;
        overflow: hidden;
    }

    .kpi-card-premium::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(180deg, var(--primary-500), var(--primary-600));
        border-radius: var(--radius-sm) 0 0 var(--radius-sm);
    }

    .kpi-card-premium.success::before {
        background: linear-gradient(180deg, var(--success), var(--success-dark));
    }

    .kpi-card-premium.warning::before {
        background: linear-gradient(180deg, var(--warning), var(--warning-dark));
    }

    .kpi-card-premium.info::before {
        background: linear-gradient(180deg, var(--info), var(--info-dark));
    }

    .kpi-card-premium:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary-200);
    }

    .kpi-card-premium.success:hover {
        border-color: var(--success-light);
    }

    .kpi-card-premium.warning:hover {
        border-color: var(--warning-light);
    }

    .kpi-card-premium.info:hover {
        border-color: var(--info-light);
    }

    .kpi-header-premium {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    .kpi-icon-premium {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        transition: var(--transition-base);
    }

    .kpi-icon-premium.primary {
        background: linear-gradient(135deg,
            rgba(59, 130, 246, 0.1),
            rgba(29, 78, 216, 0.05)
        );
        color: var(--primary-600);
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .kpi-icon-premium.success {
        background: linear-gradient(135deg,
            rgba(16, 185, 129, 0.1),
            rgba(5, 150, 105, 0.05)
        );
        color: var(--success-dark);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .kpi-icon-premium.warning {
        background: linear-gradient(135deg,
            rgba(245, 158, 11, 0.1),
            rgba(217, 119, 6, 0.05)
        );
        color: var(--warning-dark);
        border: 1px solid rgba(245, 158, 11, 0.2);
    }

    .kpi-icon-premium.info {
        background: linear-gradient(135deg,
            rgba(6, 182, 212, 0.1),
            rgba(8, 145, 178, 0.05)
        );
        color: var(--info-dark);
        border: 1px solid rgba(6, 182, 212, 0.2);
    }

    .kpi-trend-premium {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: var(--transition-fast);
    }

    .trend-up {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-dark);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .trend-up i {
        color: var(--success);
    }

    .trend-down {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger-dark);
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .trend-down i {
        color: var(--danger);
    }

    .kpi-body-premium {
        position: relative;
    }

    .kpi-value-premium {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--gray-900);
        margin: 8px 0;
        line-height: 1;
        font-feature-settings: "tnum";
        font-variant-numeric: tabular-nums;
        font-family: var(--font-mono);
    }

    .kpi-label-premium {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gray-600);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 8px;
        display: block;
    }

    .kpi-progress-premium {
        margin-top: 20px;
    }

    .kpi-progress-premium .progress {
        height: 8px;
        background-color: var(--gray-100);
        border-radius: 4px;
        overflow: hidden;
    }

    .kpi-progress-premium .progress-bar {
        background: linear-gradient(90deg, var(--primary-500), var(--primary-600));
        border-radius: 4px;
        transition: width 1s ease-in-out;
    }

    .kpi-detail-premium {
        margin-top: 12px;
        font-size: 0.875rem;
        color: var(--gray-500);
    }

    .kpi-detail-premium i {
        margin-right: 6px;
        font-size: 0.75rem;
    }

    /* ===== CHART CONTAINERS PREMIUM ===== */
    .chart-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
        margin-bottom: 32px;
    }

    @media (max-width: 992px) {
        .chart-grid {
            grid-template-columns: 1fr;
        }
    }

    .chart-container-premium {
        background: var(--surface-white);
        border: var(--border-light);
        border-radius: var(--radius-xl);
        overflow: hidden;
        box-shadow: var(--shadow-md);
        transition: var(--transition-base);
    }

    .chart-container-premium:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-2px);
    }

    .chart-header-premium {
        padding: 20px 24px;
        border-bottom: var(--border-light);
        background: linear-gradient(to bottom, var(--gray-50), transparent);
    }

    .chart-header-premium h6 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--gray-900);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .chart-header-premium h6 i {
        font-size: 1rem;
    }

    .chart-header-premium .chart-actions {
        display: flex;
        gap: 8px;
    }

    .chart-header-premium .period-btn {
        padding: 6px 16px;
        border-radius: var(--radius-md);
        border: var(--border-light);
        background: var(--surface-white);
        color: var(--gray-600);
        font-size: 0.875rem;
        font-weight: 500;
        transition: var(--transition-fast);
    }

    .chart-header-premium .period-btn:hover {
        background: var(--surface-hover);
        color: var(--primary-600);
    }

    .chart-header-premium .period-btn.active {
        background: var(--primary-600);
        color: white;
        border-color: var(--primary-600);
    }

    .chart-body-premium {
        padding: 24px;
        min-height: 300px;
    }

    .chart-footer-premium {
        padding: 20px 24px;
        border-top: var(--border-light);
        background: linear-gradient(to top, var(--gray-50), transparent);
    }

    .chart-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        text-align: center;
    }

    @media (max-width: 576px) {
        .chart-stats {
            grid-template-columns: 1fr;
            gap: 12px;
        }
    }

    .chart-stat-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .chart-stat-label {
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--gray-500);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .chart-stat-value {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--gray-900);
    }

    .chart-stat-value.success {
        color: var(--success-dark);
    }

    .chart-stat-value.danger {
        color: var(--danger-dark);
    }

    /* ===== ACTIVITY & ALERTS SECTION ===== */
    .activity-alerts-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 32px;
    }

    @media (max-width: 992px) {
        .activity-alerts-grid {
            grid-template-columns: 1fr;
        }
    }

    .card-premium {
        background: var(--surface-white);
        border: var(--border-light);
        border-radius: var(--radius-xl);
        overflow: hidden;
        box-shadow: var(--shadow-md);
        transition: var(--transition-base);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .card-premium:hover {
        box-shadow: var(--shadow-lg);
    }

    .card-header-premium {
        padding: 20px 24px;
        border-bottom: var(--border-light);
        background: linear-gradient(to bottom, var(--gray-50), transparent);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-header-premium h6 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--gray-900);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .card-header-premium h6 i {
        font-size: 1rem;
    }

    .card-header-premium .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        min-width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card-body-premium {
        padding: 24px;
        flex: 1;
        overflow-y: auto;
        max-height: 400px;
    }

    .card-footer-premium {
        padding: 16px 24px;
        border-top: var(--border-light);
        background: linear-gradient(to top, var(--gray-50), transparent);
    }

    /* Timeline Premium */
    .activity-timeline-premium {
        position: relative;
        padding-left: 24px;
    }

    .timeline-item-premium {
        position: relative;
        padding: 16px 0;
        padding-left: 24px;
        border-left: 2px solid var(--gray-200);
    }

    .timeline-item-premium:last-child {
        border-left-color: transparent;
    }

    .timeline-marker-premium {
        position: absolute;
        left: -9px;
        top: 20px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 3px solid var(--surface-white);
        box-shadow: var(--shadow-sm);
        z-index: 1;
    }

    .timeline-marker-premium.primary {
        background: var(--primary-600);
    }

    .timeline-marker-premium.success {
        background: var(--success);
    }

    .timeline-marker-premium.warning {
        background: var(--warning);
    }

    .timeline-marker-premium.info {
        background: var(--info);
    }

    .timeline-content-premium {
        position: relative;
    }

    .timeline-content-premium strong {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gray-900);
        margin-bottom: 4px;
    }

    .timeline-content-premium small {
        font-size: 0.75rem;
        color: var(--gray-500);
        line-height: 1.4;
    }

    .timeline-content-premium .timeline-time {
        position: absolute;
        right: 0;
        top: 0;
        font-size: 0.75rem;
        color: var(--gray-400);
    }

    .timeline-user-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        background: var(--gray-100);
        border-radius: var(--radius-md);
        font-size: 0.75rem;
        color: var(--gray-700);
        margin-top: 8px;
    }

    /* Alerts List Premium */
    .alerts-list-premium {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .alert-item-premium {
        display: flex;
        gap: 16px;
        padding: 16px;
        background: var(--gray-50);
        border-radius: var(--radius-lg);
        border-left: 4px solid transparent;
        transition: var(--transition-fast);
        cursor: pointer;
    }

    .alert-item-premium:hover {
        background: var(--surface-hover);
        transform: translateX(4px);
    }

    .alert-item-premium.high {
        border-left-color: var(--danger);
    }

    .alert-item-premium.medium {
        border-left-color: var(--warning);
    }

    .alert-item-premium.low {
        border-left-color: var(--info);
    }

    .alert-icon-premium {
        width: 40px;
        height: 40px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .alert-item-premium.high .alert-icon-premium {
        background: var(--danger-light);
        color: var(--danger);
    }

    .alert-item-premium.medium .alert-icon-premium {
        background: var(--warning-light);
        color: var(--warning-dark);
    }

    .alert-item-premium.low .alert-icon-premium {
        background: var(--info-light);
        color: var(--info-dark);
    }

    .alert-content-premium {
        flex: 1;
        min-width: 0;
    }

    .alert-title-premium {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gray-900);
        margin-bottom: 4px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .alert-time-premium {
        font-size: 0.75rem;
        color: var(--gray-400);
        white-space: nowrap;
    }

    .alert-description-premium {
        font-size: 0.8125rem;
        color: var(--gray-600);
        line-height: 1.4;
        margin-bottom: 8px;
    }

    .alert-action-premium {
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--primary-600);
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
        transition: var(--transition-fast);
    }

    .alert-action-premium:hover {
        color: var(--primary-800);
    }

    /* ===== ARRIVALS & STAYS SECTION ===== */
    .operations-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 32px;
    }

    @media (max-width: 992px) {
        .operations-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Arrivals List Premium */
    .arrivals-list-premium {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .arrival-item-premium {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px;
        background: var(--gray-50);
        border-radius: var(--radius-lg);
        transition: var(--transition-fast);
        cursor: pointer;
    }

    .arrival-item-premium:hover {
        background: var(--surface-hover);
        transform: translateX(4px);
    }

    .arrival-date-premium {
        width: 56px;
        height: 56px;
        border-radius: var(--radius-lg);
        background: linear-gradient(135deg, var(--success), var(--success-dark));
        color: white;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: var(--shadow-md);
    }

    .arrival-date-day {
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 1;
    }

    .arrival-date-month {
        font-size: 0.6875rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-top: 2px;
    }

    .arrival-info-premium {
        flex: 1;
        min-width: 0;
    }

    .arrival-client-premium {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gray-900);
        margin-bottom: 4px;
    }

    .arrival-details-premium {
        font-size: 0.75rem;
        color: var(--gray-600);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .arrival-details-premium i {
        font-size: 0.625rem;
    }

    .arrival-meta-premium {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 4px;
        flex-shrink: 0;
    }

    .arrival-duration-badge {
        padding: 4px 10px;
        background: var(--success-light);
        color: var(--success-dark);
        border-radius: var(--radius-md);
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .arrival-time-premium {
        font-size: 0.75rem;
        color: var(--gray-500);
        white-space: nowrap;
    }

    /* Stays List Premium */
    .stays-list-premium {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .stay-item-premium {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px;
        background: var(--gray-50);
        border-radius: var(--radius-lg);
        transition: var(--transition-fast);
        cursor: pointer;
    }

    .stay-item-premium:hover {
        background: var(--surface-hover);
        transform: translateX(4px);
    }

    .stay-avatar-premium {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-lg);
        background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        font-weight: 600;
        flex-shrink: 0;
        box-shadow: var(--shadow-md);
    }

    .stay-info-premium {
        flex: 1;
        min-width: 0;
    }

    .stay-client-premium {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gray-900);
        margin-bottom: 2px;
    }

    .stay-period-premium {
        font-size: 0.75rem;
        color: var(--gray-600);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .stay-unit-badge {
        padding: 4px 10px;
        background: var(--primary-light);
        color: var(--primary-dark);
        border-radius: var(--radius-md);
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .stay-duration-premium {
        font-size: 0.75rem;
        color: var(--gray-500);
        white-space: nowrap;
        flex-shrink: 0;
    }

    /* ===== METRICS TABLE PREMIUM ===== */
    .metrics-section-premium {
        margin-bottom: 32px;
    }

    .table-container-premium {
        background: var(--surface-white);
        border: var(--border-light);
        border-radius: var(--radius-xl);
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }

    .table-premium {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table-premium thead {
        background: linear-gradient(to bottom, var(--gray-50), var(--gray-100));
    }

    .table-premium thead th {
        padding: 20px 24px;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--gray-600);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: var(--border-light);
        white-space: nowrap;
    }

    .table-premium thead th.text-center {
        text-align: center;
    }

    .table-premium tbody tr {
        transition: var(--transition-fast);
    }

    .table-premium tbody tr:hover {
        background-color: var(--surface-hover);
    }

    .table-premium tbody td {
        padding: 20px 24px;
        border-bottom: var(--border-light);
        color: var(--gray-700);
        vertical-align: middle;
    }

    .table-premium tbody td.text-center {
        text-align: center;
    }

    .table-premium tbody tr:last-child td {
        border-bottom: none;
    }

    .metric-icon {
        width: 32px;
        height: 32px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        flex-shrink: 0;
    }

    .metric-icon.success {
        background: var(--success-light);
        color: var(--success-dark);
    }

    .metric-icon.primary {
        background: var(--primary-light);
        color: var(--primary-dark);
    }

    .metric-icon.info {
        background: var(--info-light);
        color: var(--info-dark);
    }

    .metric-icon.warning {
        background: var(--warning-light);
        color: var(--warning-dark);
    }

    .metric-name {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .metric-name strong {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gray-900);
    }

    .trend-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .trend-badge.success {
        background: var(--success-light);
        color: var(--success-dark);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .trend-badge.danger {
        background: var(--danger-light);
        color: var(--danger-dark);
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    /* ===== QUICK ACTIONS BAR PREMIUM ===== */
    .quick-actions-bar-premium {
        background: linear-gradient(135deg, var(--surface-white), var(--gray-50));
        border: var(--border-light);
        border-radius: var(--radius-xl);
        padding: 24px 32px;
        box-shadow: var(--shadow-md);
        margin-top: 32px;
    }

    .quick-actions-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .quick-actions-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1rem;
        font-weight: 600;
        color: var(--gray-900);
    }

    .quick-actions-title i {
        color: var(--primary-600);
        font-size: 1.25rem;
    }

    .quick-actions-toolbar {
        display: flex;
        gap: 8px;
    }

    .quick-actions-toolbar .btn-icon {
        width: 36px;
        height: 36px;
        border-radius: var(--radius-md);
        border: var(--border-light);
        background: var(--surface-white);
        color: var(--gray-600);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition-fast);
    }

    .quick-actions-toolbar .btn-icon:hover {
        background: var(--surface-hover);
        color: var(--primary-600);
    }

    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    @media (max-width: 1200px) {
        .quick-actions-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .quick-actions-grid {
            grid-template-columns: 1fr;
        }
    }

    .action-button-premium {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 24px 16px;
        background: var(--surface-white);
        border: var(--border-light);
        border-radius: var(--radius-lg);
        text-decoration: none;
        color: var(--gray-700);
        transition: var(--transition-base);
        cursor: pointer;
        text-align: center;
    }

    .action-button-premium:hover {
        background: var(--surface-hover);
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-200);
        color: var(--primary-700);
    }

    .action-button-premium.success:hover {
        border-color: var(--success-light);
        color: var(--success-dark);
    }

    .action-button-premium.warning:hover {
        border-color: var(--warning-light);
        color: var(--warning-dark);
    }

    .action-button-premium.info:hover {
        border-color: var(--info-light);
        color: var(--info-dark);
    }

    .action-button-premium .action-icon {
        width: 56px;
        height: 56px;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        transition: var(--transition-base);
    }

    .action-button-premium.primary .action-icon {
        background: linear-gradient(135deg, var(--primary-100), var(--primary-50));
        color: var(--primary-600);
        border: 1px solid var(--primary-200);
    }

    .action-button-premium.success .action-icon {
        background: linear-gradient(135deg, var(--success-light), rgba(16, 185, 129, 0.1));
        color: var(--success-dark);
        border: 1px solid var(--success-light);
    }

    .action-button-premium.warning .action-icon {
        background: linear-gradient(135deg, var(--warning-light), rgba(245, 158, 11, 0.1));
        color: var(--warning-dark);
        border: 1px solid var(--warning-light);
    }

    .action-button-premium.info .action-icon {
        background: linear-gradient(135deg, var(--info-light), rgba(6, 182, 212, 0.1));
        color: var(--info-dark);
        border: 1px solid var(--info-light);
    }

    .action-button-premium .action-text {
        font-size: 0.875rem;
        font-weight: 600;
        line-height: 1.4;
    }

    /* ===== EMPTY STATES ===== */
    .empty-state-premium {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 48px 24px;
        text-align: center;
    }

    .empty-state-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 24px;
        color: var(--gray-400);
        font-size: 2rem;
    }

    .empty-state-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--gray-900);
        margin-bottom: 8px;
    }

    .empty-state-description {
        font-size: 0.875rem;
        color: var(--gray-600);
        margin-bottom: 24px;
        max-width: 320px;
        line-height: 1.5;
    }

    /* ===== LOADING STATES ===== */
    .skeleton-premium {
        background: linear-gradient(
            90deg,
            var(--gray-100) 25%,
            var(--gray-200) 50%,
            var(--gray-100) 75%
        );
        background-size: 200% 100%;
        animation: loading 1.5s ease-in-out infinite;
        border-radius: var(--radius-md);
    }

    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    .skeleton-kpi {
        height: 160px;
        margin-bottom: 16px;
    }

    .skeleton-chart {
        height: 300px;
        margin-bottom: 16px;
    }

    .skeleton-table-row {
        height: 60px;
        margin-bottom: 8px;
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

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }

    .animate-slide-in-right {
        animation: slideInRight 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }

    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    /* ===== DARK MODE SUPPORT ===== */
    @media (prefers-color-scheme: dark) {
        :root {
            --surface-white: rgba(30, 41, 59, 0.95);
            --surface-card: rgba(30, 41, 59, 0.9);
            --surface-hover: rgba(51, 65, 85, 0.7);
            --gray-50: #0f172a;
            --gray-100: #1e293b;
            --gray-200: #334155;
            --gray-300: #475569;
            --gray-400: #64748b;
            --gray-500: #94a3b8;
            --gray-600: #cbd5e1;
            --gray-700: #e2e8f0;
            --gray-800: #f1f5f9;
            --gray-900: #f8fafc;
            --border-light: 1px solid var(--gray-700);
        }

        body {
            background-color: var(--gray-50);
            color: var(--gray-800);
        }
    }

    /* ===== SCROLLBAR STYLING ===== */
    .card-body-premium::-webkit-scrollbar,
    .arrivals-list-premium::-webkit-scrollbar,
    .stays-list-premium::-webkit-scrollbar,
    .alerts-list-premium::-webkit-scrollbar {
        width: 6px;
    }

    .card-body-premium::-webkit-scrollbar-track,
    .arrivals-list-premium::-webkit-scrollbar-track,
    .stays-list-premium::-webkit-scrollbar-track,
    .alerts-list-premium::-webkit-scrollbar-track {
        background: var(--gray-100);
        border-radius: 3px;
    }

    .card-body-premium::-webkit-scrollbar-thumb,
    .arrivals-list-premium::-webkit-scrollbar-thumb,
    .stays-list-premium::-webkit-scrollbar-thumb,
    .alerts-list-premium::-webkit-scrollbar-thumb {
        background: var(--gray-300);
        border-radius: 3px;
    }

    .card-body-premium::-webkit-scrollbar-thumb:hover,
    .arrivals-list-premium::-webkit-scrollbar-thumb:hover,
    .stays-list-premium::-webkit-scrollbar-thumb:hover,
    .alerts-list-premium::-webkit-scrollbar-thumb:hover {
        background: var(--gray-400);
    }

    /* ===== ACCESSIBILITY ===== */
    .btn:focus-visible,
    .action-button-premium:focus-visible,
    .alert-item-premium:focus-visible {
        outline: 2px solid var(--primary-500);
        outline-offset: 2px;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    @media (prefers-reduced-motion: reduce) {
        * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>

<div class="container-fluid px-4 py-3">

    <!-- Header du Dashboard Premium -->
    <div class="dashboard-header-premium animate-fade-in-up">
        <div class="header-content">
            <div class="header-left">
                <div class="header-icon">
                    <i class="fas fa-chart-line fa-lg"></i>
                </div>
                <div>
                    <h1 class="dashboard-title">Tableau de bord</h1>
                    <p class="dashboard-subtitle">
                        <span class="status-dot online"></span>
                        Données mises à jour il y a 2 min • {{ now()->translatedFormat('l d F Y') }}
                    </p>
                </div>
            </div>

            <div class="header-actions">
                <button class="btn-icon" onclick="refreshDashboardData()" title="Actualiser">
                    <i class="fas fa-sync-alt"></i>
                </button>
                <button class="btn-icon" onclick="toggleDarkMode()" title="Mode sombre">
                    <i class="fas fa-moon"></i>
                </button>
                <div class="dropdown">
                    <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-download me-2"></i>Exporter
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="#" onclick="exportDashboard('pdf')">
                            <i class="fas fa-file-pdf me-2"></i>PDF
                        </a>
                        <a class="dropdown-item" href="#" onclick="exportDashboard('excel')">
                            <i class="fas fa-file-excel me-2"></i>Excel
                        </a>
                        <a class="dropdown-item" href="#" onclick="exportDashboard('csv')">
                            <i class="fas fa-file-csv me-2"></i>CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="quick-stats-bar">
            <div class="quick-stat">
                <span class="stat-label">En ligne</span>
                <span class="stat-value">{{ $onlineUsers ?? 12 }}</span>
            </div>
            <div class="divider"></div>
            <div class="quick-stat">
                <span class="stat-label">Réservations ajd.</span>
                <span class="stat-value">{{ $todayBookings ?? 8 }}</span>
            </div>
            <div class="divider"></div>
            <div class="quick-stat">
                <span class="stat-label">Revenus ajd.</span>
                <span class="stat-value">{{ number_format($todayRevenue ?? 154800, 0, ',', ' ') }} FCFA</span>
            </div>
            <div class="divider"></div>
            <div class="quick-stat">
                <span class="stat-label">Taux occupation</span>
                <span class="stat-value">{{ $occupancyRate ?? 78 }}%</span>
            </div>
        </div>
    </div>

    <!-- Section 1: KPIs Principaux -->
    <div class="kpi-grid">
        <!-- Performance Globale -->
        <div class="kpi-card-premium animate-fade-in-up" style="animation-delay: 0.1s">
            <div class="kpi-header-premium">
                <div class="kpi-icon-premium primary">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="kpi-trend-premium {{ $performanceTrend >= 0 ? 'trend-up' : 'trend-down' }}">
                    <i class="fas fa-arrow-{{ $performanceTrend >= 0 ? 'up' : 'down' }}"></i>
                    {{ abs($performanceTrend) }}%
                </div>
            </div>
            <div class="kpi-body-premium">
                <div class="kpi-value-premium" data-metric="performance">{{ $performance ?? 0 }}%</div>
                <span class="kpi-label-premium">Performance Globale</span>
                <div class="kpi-progress-premium mt-3">
                    <div class="progress">
                        <div class="progress-bar" style="width: {{ $performance ?? 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenus Mensuels -->
        <div class="kpi-card-premium success animate-fade-in-up" style="animation-delay: 0.2s">
            <div class="kpi-header-premium">
                <div class="kpi-icon-premium success">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="kpi-trend-premium {{ $revenueTrend >= 0 ? 'trend-up' : 'trend-down' }}">
                    <i class="fas fa-arrow-{{ $revenueTrend >= 0 ? 'up' : 'down' }}"></i>
                    {{ abs($revenueTrend) }}%
                </div>
            </div>
            <div class="kpi-body-premium">
                <div class="kpi-value-premium" data-metric="revenue">{{ number_format($monthlyRevenue ?? 0, 0, ',', ' ') }} FCFA</div>
                <span class="kpi-label-premium">Revenus du mois</span>
                <div class="kpi-detail-premium">
                    <i class="fas fa-calendar-day"></i>
                    {{ number_format($dailyRevenue ?? 0, 0, ',', ' ') }} aujourd'hui
                </div>
            </div>
        </div>

        <!-- Taux d'Occupation -->
        <div class="kpi-card-premium info animate-fade-in-up" style="animation-delay: 0.3s">
            <div class="kpi-header-premium">
                <div class="kpi-icon-premium info">
                    <i class="fas fa-percentage"></i>
                </div>
                <div class="kpi-trend-premium {{ $occupancyTrend >= 0 ? 'trend-up' : 'trend-down' }}">
                    <i class="fas fa-arrow-{{ $occupancyTrend >= 0 ? 'up' : 'down' }}"></i>
                    {{ abs($occupancyTrend) }}%
                </div>
            </div>
            <div class="kpi-body-premium">
                <div class="kpi-value-premium" data-metric="occupancy">{{ $occupancyRate ?? 0 }}%</div>
                <span class="kpi-label-premium">Taux d'occupation</span>
                <div class="kpi-detail-premium">
                    <i class="fas fa-home"></i>
                    {{ $occupiedUnits ?? 0 }} occupés • {{ $availableUnits ?? 0 }} disponibles
                </div>
            </div>
        </div>

        <!-- Satisfaction Clients -->
        <div class="kpi-card-premium warning animate-fade-in-up" style="animation-delay: 0.4s">
            <div class="kpi-header-premium">
                <div class="kpi-icon-premium warning">
                    <i class="fas fa-smile"></i>
                </div>
                <div class="kpi-trend-premium {{ $satisfactionTrend >= 0 ? 'trend-up' : 'trend-down' }}">
                    <i class="fas fa-arrow-{{ $satisfactionTrend >= 0 ? 'up' : 'down' }}"></i>
                    {{ abs($satisfactionTrend) }}%
                </div>
            </div>
            <div class="kpi-body-premium">
                <div class="kpi-value-premium" data-metric="satisfaction">{{ $clientSatisfaction ?? 0 }}%</div>
                <span class="kpi-label-premium">Satisfaction clients</span>
                <div class="kpi-detail-premium">
                    Basé sur {{ $reviewsCount ?? 0 }} avis
                </div>
            </div>
        </div>
    </div>

    <!-- Section 2: Graphiques -->
    <div class="chart-grid">
        <!-- Graphique Revenus & Dépenses -->
        <div class="chart-container-premium animate-fade-in-up" style="animation-delay: 0.2s">
            <div class="chart-header-premium">
                <div class="d-flex justify-content-between align-items-center">
                    <h6>
                        <i class="fas fa-chart-line text-primary"></i>
                        Revenus & Dépenses (12 derniers mois)
                    </h6>
                    <div class="chart-actions">
                        <button class="period-btn active" data-period="12">12m</button>
                        <button class="period-btn" data-period="6">6m</button>
                        <button class="period-btn" data-period="3">3m</button>
                        <button class="period-btn" data-period="1">1m</button>
                    </div>
                </div>
            </div>
            <div class="chart-body-premium">
                <div style="height: 300px;">
                    <canvas id="revenueExpenseChart" data-chart="revenue-expense"></canvas>
                </div>
            </div>
            <div class="chart-footer-premium">
                <div class="chart-stats">
                    <div class="chart-stat-item">
                        <span class="chart-stat-label">Revenus totaux</span>
                        <span class="chart-stat-value success">{{ number_format($totalRevenue ?? 0, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="chart-stat-item">
                        <span class="chart-stat-label">Dépenses totales</span>
                        <span class="chart-stat-value danger">{{ number_format($totalExpenses ?? 0, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="chart-stat-item">
                        <span class="chart-stat-label">Bénéfice net</span>
                        <span class="chart-stat-value {{ ($totalRevenue - $totalExpenses) >= 0 ? 'success' : 'danger' }}">
                            {{ number_format($totalRevenue - $totalExpenses, 0, ',', ' ') }} FCFA
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphique Répartition des Réservations -->
        <div class="chart-container-premium animate-fade-in-up" style="animation-delay: 0.3s">
            <div class="chart-header-premium">
                <h6>
                    <i class="fas fa-chart-pie text-success"></i>
                    Répartition des réservations
                </h6>
            </div>
            <div class="chart-body-premium">
                <div style="height: 250px;">
                    <canvas id="bookingDistributionChart" data-chart="booking-distribution"></canvas>
                </div>
            </div>
            <div class="chart-footer-premium">
                <div class="chart-stats">
                    <div class="chart-stat-item">
                        <span class="chart-stat-label">Confirmées</span>
                        <span class="chart-stat-value">{{ $confirmedBookings ?? 0 }}</span>
                    </div>
                    <div class="chart-stat-item">
                        <span class="chart-stat-label">En attente</span>
                        <span class="chart-stat-value">{{ $pendingBookings ?? 0 }}</span>
                    </div>
                    <div class="chart-stat-item">
                        <span class="chart-stat-label">Annulées</span>
                        <span class="chart-stat-value">{{ $cancelledBookings ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 3: Activité & Alertes -->
    <div class="activity-alerts-grid">
        <!-- Activité Récente -->
        <div class="card-premium animate-fade-in-up" style="animation-delay: 0.2s">
            <div class="card-header-premium">
                <h6>
                    <i class="fas fa-history text-info"></i>
                    Activité récente
                </h6>
                <span class="badge bg-info">{{ $recentActivities->count() }}</span>
            </div>
            <div class="card-body-premium">
                @if($recentActivities->count() > 0)
                <div class="activity-timeline-premium">
                    @foreach($recentActivities as $activity)
                    <div class="timeline-item-premium">
                        <div class="timeline-marker-premium {{ $activity->type_color ?? 'primary' }}"></div>
                        <div class="timeline-content-premium">
                            <strong>{{ $activity->title }}</strong>
                            <small>{{ $activity->description }}</small>
                            @if($activity->user)
                            <div class="timeline-user-badge">
                                <i class="fas fa-user"></i>
                                {{ $activity->user->name }}
                            </div>
                            @endif
                            <div class="timeline-time">{{ $activity->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state-premium">
                    <div class="empty-state-icon">
                        <i class="fas fa-stream"></i>
                    </div>
                    <h4 class="empty-state-title">Aucune activité récente</h4>
                    <p class="empty-state-description">
                        Les activités récentes apparaîtront ici lorsqu'elles seront disponibles.
                    </p>
                </div>
                @endif
            </div>
            <div class="card-footer-premium">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-info w-100">
                    <i class="fas fa-list me-2"></i>Voir toute l'activité
                </a>
            </div>
        </div>

        <!-- Alertes & Notifications -->
        <div class="card-premium animate-fade-in-up" style="animation-delay: 0.3s">
            <div class="card-header-premium">
                <h6>
                    <i class="fas fa-bell text-warning"></i>
                    Alertes importantes
                </h6>
                <span class="badge bg-warning">{{ $alerts->count() }}</span>
            </div>
            <div class="card-body-premium">
                @if($alerts->count() > 0)
                <div class="alerts-list-premium">
                    @foreach($alerts as $alert)
                    <div class="alert-item-premium {{ $alert->priority }}" onclick="handleAlertClick('{{ $alert->id }}')">
                        <div class="alert-icon-premium">
                            <i class="fas fa-{{ $alert->icon }}"></i>
                        </div>
                        <div class="alert-content-premium">
                            <div class="alert-title-premium">
                                <span>{{ $alert->title }}</span>
                                <span class="alert-time-premium">{{ $alert->created_at->format('H:i') }}</span>
                            </div>
                            <p class="alert-description-premium">{{ Str::limit($alert->description, 100) }}</p>
                            @if($alert->action_url)
                            <a href="{{ $alert->action_url }}" class="alert-action-premium">
                                <i class="fas fa-external-link-alt me-1"></i>Traiter
                            </a>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state-premium">
                    <div class="empty-state-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h4 class="empty-state-title">Aucune alerte en attente</h4>
                    <p class="empty-state-description">
                        Toutes les alertes sont traitées. C'est excellent !
                    </p>
                </div>
                @endif
            </div>
            <div class="card-footer-premium">
                <div class="row g-2">
                    <div class="col">
                        <button class="btn btn-outline-warning w-100" onclick="markAllAlertsAsRead()">
                            <i class="fas fa-check-double me-2"></i>Tout marquer comme lu
                        </button>
                    </div>
                    <div class="col">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-cog me-2"></i>Gérer les alertes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 4: Arrivées & Séjours -->
    <div class="operations-grid">
        <!-- Arrivées à venir -->
        <div class="card-premium animate-fade-in-up" style="animation-delay: 0.2s">
            <div class="card-header-premium">
                <h6>
                    <i class="fas fa-calendar-plus text-success"></i>
                    Arrivées prévues (7 jours)
                </h6>
                <span class="badge bg-success">{{ $upcomingArrivals->count() }}</span>
            </div>
            <div class="card-body-premium">
                @if($upcomingArrivals->count() > 0)
                <div class="arrivals-list-premium">
                    @foreach($upcomingArrivals as $arrival)
                    <div class="arrival-item-premium" onclick="viewReservation('{{ $arrival->id }}')">
                        <div class="arrival-date-premium">
                            <div class="arrival-date-day">{{ $arrival->check_in->format('d') }}</div>
                            <div class="arrival-date-month">{{ $arrival->check_in->format('M') }}</div>
                        </div>
                        <div class="arrival-info-premium">
                            <div class="arrival-client-premium">{{ $arrival->client->full_name }}</div>
                            <div class="arrival-details-premium">
                                <i class="fas fa-home"></i>
                                {{ $arrival->unit->reference }} • {{ $arrival->unit->residence->name }}
                            </div>
                        </div>
                        <div class="arrival-meta-premium">
                            <span class="arrival-duration-badge">
                                <i class="fas fa-moon"></i>
                                {{ $arrival->nights_count }} nuit(s)
                            </span>
                            <span class="arrival-time-premium">
                                {{ $arrival->check_in->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state-premium">
                    <div class="empty-state-icon">
                        <i class="fas fa-calendar-times"></i>
                    </div>
                    <h4 class="empty-state-title">Aucune arrivée prévue</h4>
                    <p class="empty-state-description">
                        Aucun client n'est attendu dans les 7 prochains jours.
                    </p>
                </div>
                @endif
            </div>
            <div class="card-footer-premium">
                <div class="row g-2">
                    <div class="col">
                        <a href="{{ route('admin.reservations.create') }}" class="btn btn-success w-100">
                            <i class="fas fa-plus me-2"></i>Nouvelle réservation
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-list me-2"></i>Toutes les réservations
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Séjours en cours -->
        <div class="card-premium animate-fade-in-up" style="animation-delay: 0.3s">
            <div class="card-header-premium">
                <h6>
                    <i class="fas fa-key text-primary"></i>
                    Séjours en cours
                </h6>
                <span class="badge bg-primary">{{ $currentStays->count() }}</span>
            </div>
            <div class="card-body-premium">
                @if($currentStays->count() > 0)
                <div class="stays-list-premium">
                    @foreach($currentStays as $stay)
                    <div class="stay-item-premium" onclick="viewStay('{{ $stay->id }}')">
                        <div class="stay-avatar-premium">
                            {{ strtoupper(substr($stay->client->first_name, 0, 1)) }}{{ strtoupper(substr($stay->client->last_name, 0, 1)) }}
                        </div>
                        <div class="stay-info-premium">
                            <div class="stay-client-premium">{{ $stay->client->full_name }}</div>
                            <div class="stay-period-premium">
                                <span class="stay-unit-badge">
                                    <i class="fas fa-home"></i>
                                    {{ $stay->unit->reference }}
                                </span>
                                <span>{{ $stay->unit->residence->name }}</span>
                            </div>
                        </div>
                        <div class="stay-duration-premium">
                            {{ $stay->check_in->format('d/m') }} - {{ $stay->check_out->format('d/m') }}
                            <div class="small text-muted mt-1">
                                {{ $stay->nights_remaining }} nuit(s) restante(s)
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state-premium">
                    <div class="empty-state-icon">
                        <i class="fas fa-door-closed"></i>
                    </div>
                    <h4 class="empty-state-title">Aucun séjour en cours</h4>
                    <p class="empty-state-description">
                        Tous les logements sont actuellement disponibles.
                    </p>
                </div>
                @endif
            </div>
            <div class="card-footer-premium">
                <div class="row g-2">
                    <div class="col">
                        <a href="{{ route('admin.sejours.index') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-list me-2"></i>Tous les séjours
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('admin.sejours.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i>Nouveau séjour
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 5: Métriques Détaillées -->
    <div class="metrics-section-premium">
        <div class="chart-container-premium animate-fade-in-up" style="animation-delay: 0.2s">
            <div class="chart-header-premium">
                <h6>
                    <i class="fas fa-table text-primary"></i>
                    Métriques détaillées
                </h6>
            </div>
            <div class="card-body-premium p-0">
                <div class="table-container-premium">
                    <table class="table-premium">
                        <thead>
                            <tr>
                                <th>Métrique</th>
                                <th class="text-center">Aujourd'hui</th>
                                <th class="text-center">Hier</th>
                                <th class="text-center">Cette semaine</th>
                                <th class="text-center">Ce mois</th>
                                <th class="text-center">Évolution</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="metric-name">
                                        <div class="metric-icon success">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </div>
                                        <strong>Revenus</strong>
                                    </div>
                                </td>
                                <td class="text-center">{{ number_format($todayRevenue, 0, ',', ' ') }} FCFA</td>
                                <td class="text-center">{{ number_format($yesterdayRevenue, 0, ',', ' ') }} FCFA</td>
                                <td class="text-center">{{ number_format($weekRevenue, 0, ',', ' ') }} FCFA</td>
                                <td class="text-center">{{ number_format($monthRevenue, 0, ',', ' ') }} FCFA</td>
                                <td class="text-center">
                                    <span class="trend-badge {{ $revenueGrowth >= 0 ? 'success' : 'danger' }}">
                                        <i class="fas fa-arrow-{{ $revenueGrowth >= 0 ? 'up' : 'down' }}"></i>
                                        {{ abs($revenueGrowth) }}%
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="metric-name">
                                        <div class="metric-icon primary">
                                            <i class="fas fa-bed"></i>
                                        </div>
                                        <strong>Nouvelles réservations</strong>
                                    </div>
                                </td>
                                <td class="text-center">{{ $todayBookings }}</td>
                                <td class="text-center">{{ $yesterdayBookings }}</td>
                                <td class="text-center">{{ $weekBookings }}</td>
                                <td class="text-center">{{ $monthBookings }}</td>
                                <td class="text-center">
                                    <span class="trend-badge {{ $bookingGrowth >= 0 ? 'success' : 'danger' }}">
                                        <i class="fas fa-arrow-{{ $bookingGrowth >= 0 ? 'up' : 'down' }}"></i>
                                        {{ abs($bookingGrowth) }}%
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="metric-name">
                                        <div class="metric-icon info">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <strong>Nouveaux clients</strong>
                                    </div>
                                </td>
                                <td class="text-center">{{ $todayClients }}</td>
                                <td class="text-center">{{ $yesterdayClients }}</td>
                                <td class="text-center">{{ $weekClients }}</td>
                                <td class="text-center">{{ $monthClients }}</td>
                                <td class="text-center">
                                    <span class="trend-badge {{ $clientGrowth >= 0 ? 'success' : 'danger' }}">
                                        <i class="fas fa-arrow-{{ $clientGrowth >= 0 ? 'up' : 'down' }}"></i>
                                        {{ abs($clientGrowth) }}%
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="metric-name">
                                        <div class="metric-icon warning">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </div>
                                        <strong>Incidents signalés</strong>
                                    </div>
                                </td>
                                <td class="text-center">{{ $todayIncidents }}</td>
                                <td class="text-center">{{ $yesterdayIncidents }}</td>
                                <td class="text-center">{{ $weekIncidents }}</td>
                                <td class="text-center">{{ $monthIncidents }}</td>
                                <td class="text-center">
                                    <span class="trend-badge {{ $incidentGrowth <= 0 ? 'success' : 'danger' }}">
                                        <i class="fas fa-arrow-{{ $incidentGrowth <= 0 ? 'down' : 'up' }}"></i>
                                        {{ abs($incidentGrowth) }}%
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 6: Actions Rapides -->
    <div class="quick-actions-bar-premium animate-fade-in-up" style="animation-delay: 0.3s">
        <div class="quick-actions-header">
            <div class="quick-actions-title">
                <i class="fas fa-bolt"></i>
                <span>Actions rapides</span>
            </div>
            <div class="quick-actions-toolbar">
                <button class="btn-icon" onclick="toggleActionsView()" title="Changer la vue">
                    <i class="fas fa-th"></i>
                </button>
                <button class="btn-icon" onclick="reorderActions()" title="Réorganiser">
                    <i class="fas fa-sort"></i>
                </button>
            </div>
        </div>

        <div class="quick-actions-grid">
            <a href="{{ route('admin.reservations.create') }}" class="action-button-premium success">
                <div class="action-icon">
                    <i class="fas fa-calendar-plus"></i>
                </div>
                <div class="action-text">
                    Nouvelle<br>réservation
                </div>
            </a>

            <a href="{{ route('admin.paiements.create') }}" class="action-button-premium primary">
                <div class="action-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <div class="action-text">
                    Enregistrer<br>paiement
                </div>
            </a>

            <a href="{{ route('admin.incidents.create') }}" class="action-button-premium warning">
                <div class="action-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="action-text">
                    Signaler<br>incident
                </div>
            </a>

            <a href="{{ route('admin.clients.create') }}" class="action-button-premium info">
                <div class="action-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="action-text">
                    Nouveau<br>client
                </div>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Configuration globale
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser les graphiques
        initPremiumCharts();

        // Initialiser les event listeners
        initPremiumEventListeners();

        // Démarrer les mises à jour en temps réel
        startLiveUpdates();

        // Animer les éléments au chargement
        animateElementsOnLoad();
    });

    // Initialiser les graphiques premium
    function initPremiumCharts() {
        // Graphique Revenus & Dépenses
        const revenueExpenseCtx = document.getElementById('revenueExpenseChart');
        if (revenueExpenseCtx) {
            const ctx = revenueExpenseCtx.getContext('2d');

            // Créer un gradient pour le remplissage
            const revenueGradient = ctx.createLinearGradient(0, 0, 0, 300);
            revenueGradient.addColorStop(0, 'rgba(16, 185, 129, 0.2)');
            revenueGradient.addColorStop(1, 'rgba(16, 185, 129, 0.05)');

            const expenseGradient = ctx.createLinearGradient(0, 0, 0, 300);
            expenseGradient.addColorStop(0, 'rgba(239, 68, 68, 0.2)');
            expenseGradient.addColorStop(1, 'rgba(239, 68, 68, 0.05)');

            window.revenueExpenseChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($revenueLabels ?? ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc']) !!},
                    datasets: [
                        {
                            label: 'Revenus',
                            data: {!! json_encode($revenueData ?? [850000, 920000, 780000, 950000, 1020000, 1100000, 980000, 1050000, 1150000, 1250000, 1180000, 1300000]) !!},
                            borderColor: '#10b981',
                            backgroundColor: revenueGradient,
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#10b981',
                            pointBorderWidth: 2,
                            pointRadius: 6,
                            pointHoverRadius: 8
                        },
                        {
                            label: 'Dépenses',
                            data: {!! json_encode($expenseData ?? [450000, 480000, 420000, 460000, 490000, 520000, 480000, 500000, 550000, 580000, 520000, 600000]) !!},
                            borderColor: '#ef4444',
                            backgroundColor: expenseGradient,
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#ef4444',
                            pointBorderWidth: 2,
                            pointRadius: 6,
                            pointHoverRadius: 8
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: {
                                    size: 13,
                                    family: 'Inter'
                                },
                                padding: 20,
                                usePointStyle: true
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(30, 41, 59, 0.95)',
                            titleColor: '#f8fafc',
                            bodyColor: '#e2e8f0',
                            borderColor: '#334155',
                            borderWidth: 1,
                            cornerRadius: 8,
                            padding: 12,
                            displayColors: true,
                            callbacks: {
                                label: function(context) {
                                    return `${context.dataset.label}: ${new Intl.NumberFormat('fr-FR').format(context.raw)} FCFA`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                color: 'rgba(226, 232, 240, 0.5)',
                                drawBorder: false
                            },
                            ticks: {
                                font: {
                                    size: 12
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(226, 232, 240, 0.5)',
                                drawBorder: false
                            },
                            ticks: {
                                callback: function(value) {
                                    if (value >= 1000000) return (value / 1000000).toFixed(1) + 'M';
                                    if (value >= 1000) return (value / 1000).toFixed(0) + 'K';
                                    return value;
                                }
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    animation: {
                        duration: 1000,
                        easing: 'easeOutQuart'
                    }
                }
            });
        }

        // Graphique Répartition des Réservations
        const bookingDistributionCtx = document.getElementById('bookingDistributionChart');
        if (bookingDistributionCtx) {
            window.bookingDistributionChart = new Chart(bookingDistributionCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Confirmées', 'En attente', 'Annulées'],
                    datasets: [{
                        data: [
                            {{ $confirmedBookings ?? 42 }},
                            {{ $pendingBookings ?? 8 }},
                            {{ $cancelledBookings ?? 3 }}
                        ],
                        backgroundColor: [
                            '#3b82f6',
                            '#f59e0b',
                            '#ef4444'
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 3,
                        hoverOffset: 15
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 12
                                },
                                padding: 20
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((context.raw / total) * 100);
                                    return `${context.label}: ${context.raw} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    animation: {
                        animateScale: true,
                        animateRotate: true,
                        duration: 1000
                    }
                }
            });
        }
    }

    // Initialiser les event listeners premium
    function initPremiumEventListeners() {
        // Boutons de période des graphiques
        document.querySelectorAll('.period-btn').forEach(button => {
            button.addEventListener('click', function() {
                const period = this.textContent.replace('m', '');

                // Mettre à jour l'état actif
                document.querySelectorAll('.period-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                this.classList.add('active');

                // Animation de clic
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);

                // Charger les données
                loadChartData(period);
            });
        });

        // Bouton de rafraîchissement
        const refreshBtn = document.querySelector('[onclick*="refreshDashboardData"]');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', function(e) {
                if (e.detail === 0) return;

                const icon = this.querySelector('i');
                icon.classList.add('fa-spin');

                refreshDashboardData().finally(() => {
                    setTimeout(() => {
                        icon.classList.remove('fa-spin');
                    }, 500);
                });
            });
        }

        // Cards interactives
        document.querySelectorAll('.kpi-card-premium, .arrival-item-premium, .stay-item-premium, .alert-item-premium').forEach(card => {
            card.addEventListener('click', function(e) {
                if (e.target.tagName === 'A' || e.target.closest('a')) {
                    return;
                }

                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });

        // Actions rapides
        document.querySelectorAll('.action-button-premium').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();

                // Animation de clic
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                    window.location.href = this.href;
                }, 150);
            });
        });
    }

    // Rafraîchir les données du dashboard
    async function refreshDashboardData() {
        try {
            showLoadingOverlay();

            const response = await fetch('/api/dashboard/refresh', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (response.ok) {
                const data = await response.json();
                updateDashboardWithData(data);

                showNotification('Données rafraîchies avec succès', 'success');
            } else {
                throw new Error('Erreur lors du rafraîchissement');
            }
        } catch (error) {
            console.error('Erreur:', error);
            showNotification('Erreur lors du rafraîchissement', 'error');
        } finally {
            hideLoadingOverlay();
        }
    }

    // Mettre à jour le dashboard avec les nouvelles données
    function updateDashboardWithData(data) {
        // Mettre à jour les KPI
        document.querySelectorAll('[data-metric]').forEach(element => {
            const metric = element.getAttribute('data-metric');
            if (data[metric] !== undefined) {
                animateCounter(element, element.textContent, formatMetricValue(metric, data[metric]));
            }
        });

        // Mettre à jour les graphiques
        if (window.revenueExpenseChart && data.revenueData) {
            window.revenueExpenseChart.data.labels = data.revenueLabels;
            window.revenueExpenseChart.data.datasets[0].data = data.revenueData;
            window.revenueExpenseChart.data.datasets[1].data = data.expenseData;
            window.revenueExpenseChart.update('none');
        }
    }

    // Formater les valeurs des métriques
    function formatMetricValue(metric, value) {
        switch(metric) {
            case 'revenue':
            case 'monthlyRevenue':
                return new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
            case 'performance':
            case 'occupancy':
            case 'satisfaction':
                return value + '%';
            default:
                return value;
        }
    }

    // Animer un compteur
    function animateCounter(element, startValue, endValue) {
        const start = parseFloat(startValue.replace(/[^\d.-]/g, ''));
        const end = parseFloat(endValue.replace(/[^\d.-]/g, ''));

        if (isNaN(start) || isNaN(end) || start === end) {
            element.textContent = endValue;
            return;
        }

        const duration = 1000;
        const startTime = performance.now();

        function updateCounter(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);

            // Easing function
            const easeOutQuart = 1 - Math.pow(1 - progress, 4);
            const current = start + (end - start) * easeOutQuart;

            if (element.getAttribute('data-metric').includes('revenue')) {
                element.textContent = new Intl.NumberFormat('fr-FR').format(Math.round(current)) + ' FCFA';
            } else if (element.getAttribute('data-metric').includes('performance') ||
                      element.getAttribute('data-metric').includes('occupancy') ||
                      element.getAttribute('data-metric').includes('satisfaction')) {
                element.textContent = Math.round(current) + '%';
            } else {
                element.textContent = Math.round(current);
            }

            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = endValue;
            }
        }

        requestAnimationFrame(updateCounter);
    }

    // Charger les données d'un graphique
    async function loadChartData(period) {
        try {
            const response = await fetch(`/api/dashboard/chart-data?period=${period}`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            if (response.ok) {
                const data = await response.json();

                if (window.revenueExpenseChart) {
                    window.revenueExpenseChart.data.labels = data.labels;
                    window.revenueExpenseChart.data.datasets[0].data = data.revenues;
                    window.revenueExpenseChart.data.datasets[1].data = data.expenses;
                    window.revenueExpenseChart.update();
                }
            }
        } catch (error) {
            console.error('Erreur lors du chargement des données:', error);
        }
    }

    // Marquer toutes les alertes comme lues
    async function markAllAlertsAsRead() {
        try {
            const response = await fetch('/api/alerts/mark-all-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                // Animer la disparition des alertes
                document.querySelectorAll('.alert-item-premium').forEach((alert, index) => {
                    setTimeout(() => {
                        alert.style.opacity = '0';
                        alert.style.transform = 'translateX(20px)';
                        setTimeout(() => {
                            alert.style.display = 'none';
                        }, 300);
                    }, index * 100);
                });

                // Mettre à jour le badge
                const badge = document.querySelector('.card-header-premium .badge');
                if (badge) {
                    badge.textContent = '0';
                    badge.classList.remove('bg-warning');
                    badge.classList.add('bg-secondary');

                    // Afficher l'état vide
                    setTimeout(() => {
                        const cardBody = document.querySelector('.alerts-list-premium').parentElement;
                        cardBody.innerHTML = `
                            <div class="empty-state-premium">
                                <div class="empty-state-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <h4 class="empty-state-title">Aucune alerte en attente</h4>
                                <p class="empty-state-description">
                                    Toutes les alertes ont été marquées comme lues.
                                </p>
                            </div>
                        `;
                    }, 500);
                }

                showNotification('Toutes les alertes ont été marquées comme lues', 'success');
            }
        } catch (error) {
            console.error('Erreur:', error);
            showNotification('Erreur lors de la mise à jour des alertes', 'error');
        }
    }

    // Exporter le dashboard
    async function exportDashboard(format = 'pdf') {
        try {
            showLoadingOverlay();

            const response = await fetch(`/api/dashboard/export?format=${format}`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            if (response.ok) {
                const blob = await response.blob();
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `dashboard-export-${new Date().toISOString().split('T')[0]}.${format}`;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);

                showNotification(`Dashboard exporté en ${format.toUpperCase()}`, 'success');
            } else {
                throw new Error('Erreur lors de l\'export');
            }
        } catch (error) {
            console.error('Erreur lors de l\'export:', error);
            showNotification('Erreur lors de l\'export', 'error');
        } finally {
            hideLoadingOverlay();
        }
    }

    // Mises à jour en temps réel
    function startLiveUpdates() {
        // Mettre à jour l'heure toutes les minutes
        setInterval(updateTime, 60000);

        // Vérifier les nouvelles données toutes les 30 secondes
        setInterval(async () => {
            if (navigator.onLine) {
                try {
                    const response = await fetch('/api/dashboard/live-updates');
                    if (response.ok) {
                        const data = await response.json();
                        updateLiveCounters(data);
                    }
                } catch (error) {
                    console.error('Erreur lors de la mise à jour en temps réel:', error);
                }
            }
        }, 30000);
    }

    // Mettre à jour l'heure
    function updateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('fr-FR', {
            hour: '2-digit',
            minute: '2-digit'
        });
        const dateString = now.toLocaleDateString('fr-FR', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });

        const subtitle = document.querySelector('.dashboard-subtitle');
        if (subtitle) {
            subtitle.innerHTML = `
                <span class="status-dot online"></span>
                Données mises à jour à ${timeString} • ${dateString}
            `;
        }
    }

    // Mettre à jour les compteurs en temps réel
    function updateLiveCounters(data) {
        // Animer les changements de valeurs
        document.querySelectorAll('[data-live-metric]').forEach(element => {
            const metric = element.getAttribute('data-live-metric');
            if (data[metric] !== undefined) {
                const currentValue = parseInt(element.textContent.replace(/\D/g, ''));
                const newValue = data[metric];

                if (currentValue !== newValue) {
                    animateCounter(element, currentValue, newValue);
                }
            }
        });
    }

    // Afficher une notification
    function showNotification(message, type = 'info') {
        // Supprimer les notifications existantes
        document.querySelectorAll('.notification-premium').forEach(n => n.remove());

        const notification = document.createElement('div');
        notification.className = `notification-premium notification-${type}`;
        notification.style.cssText = `
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            min-width: 300px;
            max-width: 400px;
            padding: 16px 20px;
            border-radius: var(--radius-lg);
            background: ${type === 'success' ? 'var(--success-light)' :
                        type === 'error' ? 'var(--danger-light)' :
                        type === 'warning' ? 'var(--warning-light)' :
                        'var(--info-light)'};
            color: ${type === 'success' ? 'var(--success-dark)' :
                    type === 'error' ? 'var(--danger-dark)' :
                    type === 'warning' ? 'var(--warning-dark)' :
                    'var(--info-dark)'};
            border: 1px solid ${type === 'success' ? 'var(--success)' :
                             type === 'error' ? 'var(--danger)' :
                             type === 'warning' ? 'var(--warning)' :
                             'var(--info)'};
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideInRight 0.3s ease;
            backdrop-filter: blur(10px);
        `;

        const icon = type === 'success' ? 'check-circle' :
                     type === 'error' ? 'exclamation-circle' :
                     type === 'warning' ? 'exclamation-triangle' : 'info-circle';

        notification.innerHTML = `
            <i class="fas fa-${icon} fa-lg"></i>
            <div style="flex: 1;">
                <strong style="display: block; font-size: 0.875rem; margin-bottom: 2px;">
                    ${type === 'success' ? 'Succès' :
                      type === 'error' ? 'Erreur' :
                      type === 'warning' ? 'Attention' : 'Information'}
                </strong>
                <span style="font-size: 0.8125rem;">${message}</span>
            </div>
            <button onclick="this.parentElement.remove()" style="
                background: none;
                border: none;
                color: inherit;
                cursor: pointer;
                opacity: 0.6;
                transition: opacity 0.2s;
                padding: 4px;
            ">
                <i class="fas fa-times"></i>
            </button>
        `;

        document.body.appendChild(notification);

        // Auto-remove après 5 secondes
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.animation = 'slideInRight 0.3s ease reverse';
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
    }

    // Afficher un overlay de chargement
    function showLoadingOverlay() {
        let overlay = document.querySelector('.loading-overlay-premium');

        if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'loading-overlay-premium';
            overlay.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(15, 23, 42, 0.7);
                backdrop-filter: blur(4px);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 99999;
                animation: fadeIn 0.3s ease;
            `;

            overlay.innerHTML = `
                <div style="
                    background: var(--surface-white);
                    border-radius: var(--radius-xl);
                    padding: 32px;
                    box-shadow: var(--shadow-2xl);
                    text-align: center;
                    max-width: 320px;
                    width: 90%;
                ">
                    <div class="spinner-premium" style="
                        width: 48px;
                        height: 48px;
                        border: 3px solid var(--primary-200);
                        border-top-color: var(--primary-600);
                        border-radius: 50%;
                        animation: spin 1s linear infinite;
                        margin: 0 auto 20px;
                    "></div>
                    <h4 style="
                        color: var(--gray-900);
                        font-size: 1.125rem;
                        font-weight: 600;
                        margin-bottom: 8px;
                    ">Chargement...</h4>
                    <p style="
                        color: var(--gray-600);
                        font-size: 0.875rem;
                    ">Veuillez patienter pendant la mise à jour des données.</p>
                </div>
            `;

            document.body.appendChild(overlay);
            document.body.style.overflow = 'hidden';
        }
    }

    // Masquer l'overlay de chargement
    function hideLoadingOverlay() {
        const overlay = document.querySelector('.loading-overlay-premium');
        if (overlay) {
            overlay.style.animation = 'fadeIn 0.3s ease reverse';
            setTimeout(() => {
                if (overlay.parentElement) {
                    overlay.remove();
                }
                document.body.style.overflow = '';
            }, 300);
        }
    }

    // Animer les éléments au chargement
    function animateElementsOnLoad() {
        // Ajouter des délais d'animation progressifs
        document.querySelectorAll('.animate-fade-in-up').forEach((element, index) => {
            element.style.animationDelay = `${index * 0.1}s`;
        });

        // Animer les progress bars
        document.querySelectorAll('.progress-bar').forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0%';
            setTimeout(() => {
                bar.style.width = width;
            }, 500);
        });
    }

    // Basculer le mode sombre
    function toggleDarkMode() {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';

        if (isDark) {
            document.documentElement.removeAttribute('data-theme');
            localStorage.setItem('theme', 'light');
            showNotification('Mode clair activé', 'info');
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
            localStorage.setItem('theme', 'dark');
            showNotification('Mode sombre activé', 'info');
        }
    }

    // Gérer le clic sur une alerte
    function handleAlertClick(alertId) {
        // Marquer comme lu
        fetch(`/api/alerts/${alertId}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
    }

    // Voir les détails d'une réservation
    function viewReservation(id) {
        window.location.href = `/admin/reservations/${id}`;
    }

    // Voir les détails d'un séjour
    function viewStay(id) {
        window.location.href = `/admin/sejours/${id}`;
    }

    // Basculer la vue des actions rapides
    function toggleActionsView() {
        const grid = document.querySelector('.quick-actions-grid');
        const isGrid = grid.style.gridTemplateColumns !== '1fr';

        if (isGrid) {
            grid.style.gridTemplateColumns = '1fr';
            showNotification('Vue liste activée', 'info');
        } else {
            grid.style.gridTemplateColumns = 'repeat(4, 1fr)';
            showNotification('Vue grille activée', 'info');
        }
    }

    // Réorganiser les actions rapides
    function reorderActions() {
        const grid = document.querySelector('.quick-actions-grid');
        const buttons = Array.from(grid.children);

        // Mélanger les boutons
        for (let i = buttons.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            grid.appendChild(buttons[j]);
        }

        showNotification('Actions réorganisées', 'info');
    }

    // Vérifier le mode sombre au chargement
    function checkDarkModePreference() {
        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

        if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    }

    // Exporter pour utilisation externe
    window.dashboardManager = {
        refresh: refreshDashboardData,
        export: exportDashboard,
        markAlertsRead: markAllAlertsAsRead,
        toggleDarkMode: toggleDarkMode,
        showNotification: showNotification
    };

    // Initialiser le mode sombre
    checkDarkModePreference();
</script>

<style>
    /* Animations CSS supplémentaires */
    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Mode sombre manuel */
    [data-theme="dark"] {
        --surface-white: rgba(30, 41, 59, 0.95);
        --surface-card: rgba(30, 41, 59, 0.9);
        --surface-hover: rgba(51, 65, 85, 0.7);
        --gray-50: #0f172a;
        --gray-100: #1e293b;
        --gray-200: #334155;
        --gray-300: #475569;
        --gray-400: #64748b;
        --gray-500: #94a3b8;
        --gray-600: #cbd5e1;
        --gray-700: #e2e8f0;
        --gray-800: #f1f5f9;
        --gray-900: #f8fafc;
        --border-light: 1px solid var(--gray-700);
    }

    [data-theme="dark"] body {
        background-color: var(--gray-50);
        color: var(--gray-800);
    }

    /* Responsive amélioré */
    @media (max-width: 1400px) {
        .kpi-value-premium {
            font-size: 2.25rem;
        }
    }

    @media (max-width: 1200px) {
        .kpi-value-premium {
            font-size: 2rem;
        }

        .quick-actions-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 992px) {
        .dashboard-header-premium .header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .dashboard-header-premium .header-actions {
            width: 100%;
            justify-content: flex-end;
        }

        .kpi-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .chart-grid,
        .activity-alerts-grid,
        .operations-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .dashboard-header-premium {
            padding: 20px;
        }

        .dashboard-title {
            font-size: 1.5rem;
        }

        .kpi-grid {
            grid-template-columns: 1fr;
        }

        .kpi-value-premium {
            font-size: 1.75rem;
        }

        .kpi-card-premium {
            padding: 20px;
        }

        .table-premium {
            display: block;
            overflow-x: auto;
        }

        .quick-actions-grid {
            grid-template-columns: 1fr;
        }

        .quick-stats-bar {
            flex-wrap: wrap;
            gap: 12px;
        }

        .quick-stats-bar .divider {
            display: none;
        }

        .quick-stat {
            flex: 1 0 calc(50% - 12px);
        }
    }

    @media (max-width: 576px) {
        .container-fluid {
            padding-left: 12px;
            padding-right: 12px;
        }

        .dashboard-header-premium {
            padding: 16px;
        }

        .header-icon {
            width: 48px;
            height: 48px;
        }

        .kpi-icon-premium {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }

        .kpi-value-premium {
            font-size: 1.5rem;
        }

        .chart-header-premium,
        .card-header-premium {
            padding: 16px;
        }

        .chart-body-premium,
        .card-body-premium {
            padding: 16px;
        }

        .chart-footer-premium,
        .card-footer-premium {
            padding: 16px;
        }

        .quick-actions-bar-premium {
            padding: 20px;
        }

        .notification-premium {
            min-width: calc(100% - 48px);
            max-width: calc(100% - 48px);
            right: 12px;
            left: 12px;
        }
    }

    /* Impression */
    @media print {
        .dashboard-header-premium,
        .quick-actions-bar-premium,
        .card-footer-premium,
        .chart-actions,
        .btn {
            display: none !important;
        }

        .kpi-card-premium,
        .chart-container-premium,
        .card-premium {
            break-inside: avoid;
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }

        .kpi-value-premium {
            color: #000 !important;
        }
    }
</style>
@endpush
