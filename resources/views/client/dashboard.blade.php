@extends('layouts.client')

@section('title', 'Tableau de bord - Espace Client')

@section('page-title', 'Tableau de bord')

@section('content')
    <div class="container-fluid">
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1">Bienvenue, {{ Auth::user()->name }} !</h4>
                                <p class="text-muted mb-0">
                                    Voici un aperçu de votre espace personnel
                                </p>
                            </div>
                            <div class="text-end">
                                <div class="badge bg-success fs-6">
                                    <i class="fas fa-circle me-1"></i>
                                    Client Actif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                                    <i class="fas fa-building text-primary fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1">Mes Logements</h6>
                                <h3 class="mb-0">2</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 rounded-3 p-3">
                                    <i class="fas fa-file-contract text-success fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1">Contrats Actifs</h6>
                                <h3 class="mb-0">1</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info bg-opacity-10 rounded-3 p-3">
                                    <i class="fas fa-credit-card text-info fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1">Paiements</h6>
                                <h3 class="mb-0">12</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                                    <i class="fas fa-exclamation-triangle text-warning fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1">Incidents</h6>
                                <h3 class="mb-0">0</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">
                            <i class="fas fa-clock-rotate-left me-2"></i>
                            Activité Récente
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">Paiement reçu</h6>
                                            <p class="text-muted mb-0">Loyer de Décembre 2025</p>
                                        </div>
                                        <small class="text-muted">Il y a 2 jours</small>
                                    </div>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-marker bg-primary"></div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">Nouveau contrat signé</h6>
                                            <p class="text-muted mb-0">Appartement A-204</p>
                                        </div>
                                        <small class="text-muted">Il y a 1 semaine</small>
                                    </div>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-marker bg-info"></div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">Document téléchargé</h6>
                                            <p class="text-muted mb-0">Contrat de location</p>
                                        </div>
                                        <small class="text-muted">Il y a 2 semaines</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">
                            <i class="fas fa-bell me-2"></i>
                            Notifications
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="notification-item">
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0">
                                    <div class="bg-success bg-opacity-10 rounded-circle p-2">
                                        <i class="fas fa-check text-success fs-6"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">Paiement validé</h6>
                                    <p class="text-muted mb-0 small">Votre loyer de Décembre a été encaissé</p>
                                    <small class="text-muted">Il y a 2 jours</small>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="notification-item">
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0">
                                    <div class="bg-info bg-opacity-10 rounded-circle p-2">
                                        <i class="fas fa-file text-info fs-6"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">Nouveau document</h6>
                                    <p class="text-muted mb-0 small">Votre contrat est disponible</p>
                                    <small class="text-muted">Il y a 1 semaine</small>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="text-center">
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                Voir toutes les notifications
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .timeline {
            position: relative;
            padding-left: 20px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--gray-200);
        }

        .timeline-item {
            position: relative;
            padding-bottom: 1.5rem;
        }

        .timeline-marker {
            position: absolute;
            left: -12px;
            top: 0;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 2px solid white;
        }

        .timeline-content {
            background: white;
            padding: 1rem;
            border-radius: var(--radius-md);
            border: 1px solid var(--gray-200);
            margin-left: 20px;
        }

        .notification-item {
            padding: 0.75rem 0;
        }

        .notification-item:last-child {
            padding-bottom: 0;
        }
    </style>
@endsection
