<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GestResa') }} - Gestion Résidentielle Professionnelle</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🏢</text></svg>">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #1a56db;
            --primary-dark: #1e40af;
            --primary-light: #3b82f6;
            --secondary: #1e293b;
            --accent: #0e7490;
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
            --light: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --radius-lg: 20px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --shadow-sm: 0 2px 8px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 8px 24px rgba(15, 23, 42, 0.08);
            --shadow-lg: 0 16px 48px rgba(15, 23, 42, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: #334155;
            line-height: 1.6;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .auth-wrapper::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(26, 86, 219, 0.05), rgba(59, 130, 246, 0.05));
            border-radius: 50%;
            z-index: 0;
        }

        .auth-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .logo-gradient {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            margin-bottom: 1rem;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .logo-text {
            font-size: 1.75rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .auth-subtitle {
            color: #64748b;
            font-size: 0.95rem;
            max-width: 300px;
            margin: 0 auto;
            line-height: 1.5;
        }

        .auth-card {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .auth-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg), 0 8px 32px rgba(26, 86, 219, 0.1);
        }

        .auth-card-header {
            padding: 1.75rem;
            border-bottom: 1px solid var(--gray-200);
            background: linear-gradient(to right, #f8fafc, #ffffff);
        }

        .auth-card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--secondary);
            margin: 0;
        }

        .auth-card-body {
            padding: 2rem;
        }

        .form-label {
            font-weight: 500;
            color: #475569;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .form-control {
            padding: 0.875rem 1rem;
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-md);
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: white;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(26, 86, 219, 0.1);
            outline: none;
        }

        .form-control.is-invalid {
            border-color: var(--danger);
        }

        .invalid-feedback {
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border: none;
            padding: 0.875rem 1.5rem;
            font-weight: 600;
            border-radius: var(--radius-md);
            transition: all 0.3s ease;
            color: white;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26, 86, 219, 0.3);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-outline-secondary {
            border: 2px solid var(--gray-300);
            color: #64748b;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            border-radius: var(--radius-md);
            transition: all 0.2s ease;
        }

        .btn-outline-secondary:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(26, 86, 219, 0.05);
        }

        .auth-footer {
            text-align: center;
            padding: 1.5rem 2rem;
            border-top: 1px solid var(--gray-200);
            background: #f8fafc;
            font-size: 0.875rem;
            color: #64748b;
        }

        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .auth-footer a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .auth-divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.5rem 0;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid var(--gray-200);
        }

        .auth-divider span {
            padding: 0 1rem;
            color: #94a3b8;
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* Form animations */
        .form-group {
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.4s ease-out;
            animation-fill-mode: both;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }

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

        /* Alert styles */
        .alert {
            border-radius: var(--radius-md);
            border: none;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            animation: slideInRight 0.4s ease-out;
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

        .alert-success {
            background: linear-gradient(135deg, rgba(5, 150, 105, 0.1), rgba(16, 185, 129, 0.1));
            color: #059669;
            border-left: 4px solid #059669;
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.1), rgba(239, 68, 68, 0.1));
            color: #dc2626;
            border-left: 4px solid #dc2626;
        }

        /* Social login buttons */
        .social-login {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .btn-social {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem;
            border-radius: var(--radius-md);
            font-weight: 500;
            transition: all 0.2s ease;
            border: 2px solid var(--gray-200);
            background: white;
            color: #475569;
            text-decoration: none;
        }

        .btn-social:hover {
            transform: translateY(-2px);
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(26, 86, 219, 0.05);
        }

        .btn-social.google:hover {
            border-color: #dc2626;
            color: #dc2626;
            background: rgba(220, 38, 38, 0.05);
        }

        .btn-social.facebook:hover {
            border-color: #1877f2;
            color: #1877f2;
            background: rgba(24, 119, 242, 0.05);
        }

        /* Password strength meter */
        .password-strength {
            margin-top: 0.5rem;
        }

        .strength-meter {
            height: 4px;
            background: var(--gray-200);
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 0.25rem;
        }

        .strength-meter-fill {
            height: 100%;
            width: 0%;
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .strength-text {
            font-size: 0.75rem;
            color: #94a3b8;
        }

        /* Remember me checkbox */
        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(26, 86, 219, 0.25);
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .auth-wrapper {
                padding: 1rem;
            }

            .auth-container {
                max-width: 100%;
            }

            .auth-card-body {
                padding: 1.5rem;
            }

            .logo-text {
                font-size: 1.5rem;
            }

            .social-login {
                grid-template-columns: 1fr;
            }
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            body {
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
                color: #e2e8f0;
            }

            .auth-card {
                background: #1e293b;
                border-color: #334155;
            }

            .auth-card-header {
                background: linear-gradient(to right, #0f172a, #1e293b);
                border-color: #334155;
            }

            .auth-card-title {
                color: #e2e8f0;
            }

            .form-label {
                color: #cbd5e1;
            }

            .form-control {
                background: #0f172a;
                border-color: #475569;
                color: #e2e8f0;
            }

            .form-control:focus {
                background: #0f172a;
                border-color: var(--primary-light);
                color: #e2e8f0;
            }

            .btn-outline-secondary {
                border-color: #475569;
                color: #94a3b8;
                background: transparent;
            }

            .btn-outline-secondary:hover {
                border-color: var(--primary-light);
                color: var(--primary-light);
                background: rgba(59, 130, 246, 0.1);
            }

            .auth-footer {
                background: #0f172a;
                border-color: #334155;
                color: #94a3b8;
            }

            .btn-social {
                background: #0f172a;
                border-color: #475569;
                color: #cbd5e1;
            }

            .btn-social:hover {
                background: rgba(59, 130, 246, 0.1);
                border-color: var(--primary-light);
                color: var(--primary-light);
            }

            .strength-meter {
                background: #475569;
            }

            .auth-wrapper::before {
                background: linear-gradient(45deg, rgba(26, 86, 219, 0.1), rgba(59, 130, 246, 0.1));
            }
        }

        /* Loading state */
        .btn-loading {
            position: relative;
            color: transparent !important;
        }

        .btn-loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Additional info sections */
        .info-section {
            background: linear-gradient(135deg, rgba(26, 86, 219, 0.05), rgba(59, 130, 246, 0.05));
            border-radius: var(--radius-md);
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--primary);
        }

        .info-section h6 {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .info-section p {
            color: #64748b;
            font-size: 0.875rem;
            margin: 0;
            line-height: 1.5;
        }

        /* Terms and conditions */
        .terms-text {
            font-size: 0.8rem;
            color: #94a3b8;
            text-align: center;
            margin-top: 1rem;
        }

        .terms-text a {
            color: var(--primary);
            text-decoration: none;
        }

        .terms-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-container">
            <!-- Logo & Title -->
            <div class="auth-header">
                <a href="{{ route('login') }}" class="logo-gradient">
                    <div class="logo-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="logo-text">GestResa</div>
                </a>
                <p class="auth-subtitle">
                    Système de gestion résidentielle professionnelle
                    <br>
                    <small class="text-muted">Connectez-vous pour accéder à votre espace</small>
                </p>
            </div>

            <!-- Flash Messages -->
            @if(session('status'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Main Card -->
            <div class="auth-card">
                <div class="auth-card-header">
                    <h2 class="auth-card-title">
                        @yield('auth-title', 'Connexion')
                        @hasSection('auth-icon')
                            <i class="fas @yield('auth-icon') ms-2"></i>
                        @endif
                    </h2>
                </div>

                <div class="auth-card-body">
                    @yield('content')
                </div>

                @hasSection('auth-footer')
                    <div class="auth-footer">
                        @yield('auth-footer')
                    </div>
                @endif
            </div>

            <!-- Additional Links -->
            @hasSection('auth-links')
                <div class="text-center mt-3">
                    @yield('auth-links')
                </div>
            @endif

            <!-- Copyright -->
            <div class="text-center mt-4">
                <small class="text-muted">
                    &copy; {{ date('Y') }} GestResa. Tous droits réservés.<br>
                    <small class="d-block mt-1">Version 2.0 • Système de gestion immobilière</small>
                </small>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Form validation enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn && !submitBtn.disabled) {
                        submitBtn.disabled = true;
                        submitBtn.classList.add('btn-loading');
                    }
                });
            });

            // Password strength meter
            const passwordInput = document.getElementById('password');
            if (passwordInput) {
                const strengthMeter = document.querySelector('.strength-meter-fill');
                const strengthText = document.querySelector('.strength-text');

                passwordInput.addEventListener('input', function() {
                    const password = this.value;
                    let strength = 0;

                    // Length check
                    if (password.length >= 8) strength += 25;
                    if (password.length >= 12) strength += 25;

                    // Complexity checks
                    if (/[A-Z]/.test(password)) strength += 25;
                    if (/[0-9]/.test(password)) strength += 15;
                    if (/[^A-Za-z0-9]/.test(password)) strength += 10;

                    // Update meter
                    if (strengthMeter) {
                        strengthMeter.style.width = Math.min(strength, 100) + '%';

                        // Update colors
                        if (strength < 40) {
                            strengthMeter.style.backgroundColor = '#dc2626';
                            if (strengthText) strengthText.textContent = 'Faible';
                        } else if (strength < 70) {
                            strengthMeter.style.backgroundColor = '#d97706';
                            if (strengthText) strengthText.textContent = 'Moyen';
                        } else {
                            strengthMeter.style.backgroundColor = '#059669';
                            if (strengthText) strengthText.textContent = 'Fort';
                        }
                    }
                });
            }

            // Auto-dismiss alerts
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    bsAlert.close();
                }, 5000);
            });

            // Show/hide password
            const togglePasswordBtns = document.querySelectorAll('.toggle-password');
            togglePasswordBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const targetId = this.dataset.target;
                    const passwordField = document.getElementById(targetId);

                    if (passwordField) {
                        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                        passwordField.setAttribute('type', type);

                        // Toggle icon
                        const icon = this.querySelector('i');
                        if (icon) {
                            icon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
                        }
                    }
                });
            });
        });

        // Prevent form resubmission on refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>

    @stack('scripts')
</body>
</html>
