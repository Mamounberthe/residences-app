@extends('layouts.app')

@section('title', 'Dashboard  - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Vue d\'ensemble de votre activité')

@section('content')
<div class="container-fluid">

    <!-- Métriques Rapides -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card-pro glass-enhanced">
                <div class="p-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-chart-network me-2"></i>
                            Métriques clés
                        </h6>
                        <small class="text-muted">Mise à jour en temps réel</small>
                    </div>
                </div>
                <div class="p-3">
                    <div class="row text-center responsive-grid">
                        <div class="metric-col mb-3">
                            <div class="metric-circle bg-primary">
                                <i class="fas fa-users"></i>
                            </div>
                            <h5 class="mt-2 metric-value">{{ $clientsActifs ?? 0 }}</h5>
                            <small class="text-muted">Clients actifs</small>
                        </div>
                        <div class="metric-col mb-3">
                            <div class="metric-circle bg-success">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <h5 class="mt-2 metric-value">{{ $sejoursEnCours ?? 0 }}</h5>
                            <small class="text-muted">Séjours en cours</small>
                        </div>
                        <div class="metric-col mb-3">
                            <div class="metric-circle bg-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h5 class="mt-2 metric-value">{{ $paiementsEnAttente ?? 0 }}</h5>
                            <small class="text-muted">Paiements en attente</small>
                        </div>
                        <div class="metric-col mb-3">
                            <div class="metric-circle bg-info">
                                <i class="fas fa-percentage"></i>
                            </div>
                            <h5 class="mt-2 metric-value">{{ $tauxOccupation ?? 0 }}%</h5>
                            <small class="text-muted">Taux d'occupation</small>
                        </div>
                        <div class="metric-col mb-3">
                            <div class="metric-circle bg-secondary">
                                <i class="fas fa-arrow-trend-up"></i>
                            </div>
                            <h5 class="mt-2 metric-value">{{ number_format($revenusMoyens ?? 0, 0, ',', ' ') }} FCFA</h5>
                            <small class="text-muted">Revenus moyens/mois</small>
                        </div>
                        <div class="metric-col mb-3">
                            <div class="metric-circle bg-danger">
                                <i class="fas fa-exclamation"></i>
                            </div>
                            <h5 class="mt-2 metric-value">{{ $incidentsOuverts ?? 0 }}</h5>
                            <small class="text-muted">Incidents ouverts</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPIs Section Améliorée -->
    <div class="row mb-4 g-4">
        <div class="col-xl-3 col-lg-6">
            <div class="kpi-card primary">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">Logements totaux</div>
                        <div class="kpi-number">{{ $totalLogements }}</div>
                        <div class="d-flex align-items-center gap-2 mt-2">
                            <span class="badge-pill bg-primary">{{ $logementsOccupes }} occupés</span>
                            <span class="badge-pill bg-success">{{ $logementsLibres }} libres</span>
                        </div>
                    </div>
                    <div class="kpi-icon bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-home fa-lg"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="kpi-trend {{ $tauxOccupation >= 70 ? 'trend-up' : 'trend-down' }}">
                        <i class="fas fa-arrow-{{ $tauxOccupation >= 70 ? 'up' : 'down' }} me-1"></i>
                        {{ $tauxOccupation }}% d'occupation
                    </span>
                    <div class="progress mt-2" style="height: 4px;">
                        <div class="progress-bar bg-primary" style="width: {{ $tauxOccupation }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6">
            <div class="kpi-card success">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">Séjours actifs</div>
                        <div class="kpi-number">{{ $sejoursActifs }}</div>
                        <div class="mt-2">
                            <span class="text-muted small">
                                <i class="fas fa-calendar-check text-success me-1"></i>
                                {{ $logementsOccupes }} logements occupés
                            </span>
                        </div>
                    </div>
                    <div class="kpi-icon bg-success bg-opacity-10 text-success">
                        <i class="fas fa-calendar-check fa-lg"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Activité du jour</span>
                        <span>{{ $arriveesAujourdhui ?? 0 }} arrivées / {{ $departsAujourdhui ?? 0 }} départs</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success" style="width: {{ $tauxOccupation }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6">
            <div class="kpi-card info">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">Revenus (mois)</div>
                        <div class="kpi-number">{{ number_format($revenusMois, 0, ',', ' ') }} FCFA</div>
                        <div class="mt-2">
                            <span class="text-muted small">
                                <i class="fas fa-arrow-up text-info me-1"></i>
                                {{ number_format($revenusJour, 0, ',', ' ') }} aujourd'hui
                            </span>
                        </div>
                    </div>
                    <div class="kpi-icon bg-info bg-opacity-10 text-info">
                        <i class="fas fa-chart-line fa-lg"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="kpi-trend {{ $revenusMois >= ($revenusMoisPrecedent ?? 0) ? 'trend-up' : 'trend-down' }}">
                        <i class="fas fa-arrow-{{ $revenusMois >= ($revenusMoisPrecedent ?? 0) ? 'up' : 'down' }} me-1"></i>
                        {{ number_format(abs($revenusMois - ($revenusMoisPrecedent ?? 0)), 0, ',', ' ') }} FCFA vs mois précédent

                    </span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6">
            <div class="kpi-card warning">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">Résultat net (mois)</div>
                        <div class="kpi-number">{{ number_format($resultatNetMois, 0, ',', ' ') }} FCFA</div>
                        <div class="mt-2">
                            <span class="text-muted small">
                                <i class="fas fa-coins text-warning me-1"></i>
                                {{ number_format($depensesMois, 0, ',', ' ') }} dépenses
                            </span>
                        </div>
                    </div>
                    <div class="kpi-icon bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-coins fa-lg"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="kpi-trend {{ $resultatNetMois >= 0 ? 'trend-up' : 'trend-down' }}">
                        <i class="fas fa-arrow-{{ $resultatNetMois >= 0 ? 'up' : 'down' }} me-1"></i>
                        {{ $resultatNetMois >= 0 ? 'Bénéfice' : 'Déficit' }} de {{ number_format(abs($resultatNetMois), 0, ',', ' ') }} FCFA

                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row mb-4 g-4">
        <div class="col-xl-8">
            <div class="chart-container-pro glass-enhanced">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Revenus et Dépenses (12 derniers mois)</h6>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-primary active" data-period="12">12 mois</button>
                        <button class="btn btn-sm btn-outline-primary" data-period="6">6 mois</button>
                        <button class="btn btn-sm btn-outline-primary" data-period="3">3 mois</button>
                    </div>
                </div>
                <div style="height: 320px;">
                    <canvas id="revenueExpenseChart"></canvas>
                </div>
                <div class="mt-3 text-center">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Cliquez sur les légendes pour masquer/afficher les données
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="chart-container-pro glass-enhanced">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Dépenses par Catégorie</h6>
                    <button class="btn btn-sm btn-link text-primary" id="exportPieChart">
                        <i class="fas fa-download"></i>
                    </button>
                </div>
                <div style="height: 280px;">
                    <canvas id="expenseCategoryChart"></canvas>
                </div>
                <div class="mt-3">
                    <div class="row text-center">
                        <div class="col-6">
                            <small class="text-muted">Total dépenses</small>
                            <div class="fw-bold">{{ number_format($depensesMois, 0, ',', ' ') }} FCFA</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Moyenne/jour</small>
                            <div class="fw-bold">{{ number_format($depensesMois/30, 0, ',', ' ') }} FCFA</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline & Séjours -->
    <div class="row g-4">
        <!-- Timeline des activités -->
        <div class="col-lg-4">
            <div class="card-pro glass-enhanced">
                <div class="p-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-history text-info me-2"></i>
                            Activités récentes
                        </h6>
                        <span class="badge bg-info">{{ $activitesRecentes->count() ?? 0 }}</span>
                    </div>
                </div>
                <div class="p-3">
                    @if($activitesRecentes && $activitesRecentes->count() > 0)
                        <div class="activity-timeline">
                            @foreach($activitesRecentes as $activite)
                            <div class="timeline-item">
                                <div class="timeline-marker {{ $activite->type ?? 'default' }}-marker"></div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <strong class="small">{{ $activite->titre }}</strong>
                                        <small class="text-muted">{{ $activite->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-1 small text-muted">{{ $activite->description }}</p>
                                    @if($activite->lien)
                                    <a href="{{ $activite->lien }}" class="small text-primary">
                                        <i class="fas fa-external-link-alt me-1"></i>Voir détails
                                    </a>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-stream fa-2x text-muted mb-3"></i>
                            <p class="text-muted mb-0">Aucune activité récente</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Séjours à venir -->
        <div class="col-lg-4">
            <div class="card-pro glass-enhanced">
                <div class="p-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-calendar-plus text-success me-2"></i>
                            Séjours à venir (7 jours)
                        </h6>
                        <span class="badge bg-success">{{ $sejoursAvenir->count() }}</span>
                    </div>
                </div>
                <div class="p-3">
                    @if($sejoursAvenir->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($sejoursAvenir as $stay)
                            <a href="{{ route('admin.sejours.show', $stay) }}"
                               class="list-group-item list-group-item-action border-0 px-0 py-2 hover-lift">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $stay->client->firstname }} {{ $stay->client->lastname }}</h6>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-secondary small">
                                                <i class="fas fa-home me-1"></i>{{ $stay->logement->reference }}
                                            </span>
                                            <small class="text-muted">{{ $stay->logement->residence->name }}</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-success">{{ $stay->date_entree->format('d/m') }}</span>
                                        <div class="mt-1">
                                            <small class="text-muted">Entrée dans {{ $stay->date_entree->diffInDays(now()) }} jours</small>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-2x text-muted mb-3"></i>
                            <p class="text-muted mb-0">Aucun séjour à venir</p>
                        </div>
                    @endif
                </div>
                <div class="p-3 border-top text-center">
                    <a href="{{ route('admin.sejours.index') }}" class="btn btn-sm btn-outline-success w-100">
                        <i class="fas fa-list me-1"></i> Voir tous les séjours
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Stats & Actions -->
        <div class="col-lg-4">
            <div class="card-pro glass-enhanced mb-4">
                <div class="p-3 border-bottom">
                    <h6 class="mb-0">
                        <i class="fas fa-sun text-warning me-2"></i>
                        Aujourd'hui - {{ now()->format('d/m/Y') }}
                    </h6>
                </div>
                <div class="p-3">
                    <div class="row text-center">
                        <div class="col-6 border-end">
                            <div class="metric-icon mb-2 text-success">
                                <i class="fas fa-arrow-down fa-2x"></i>
                            </div>
                            <h4 class="text-success">{{ number_format($revenusJour, 0, ',', ' ') }} FCFA</h4>
                            <p class="text-muted small mb-0">Revenus</p>
                            <small class="text-success">
                                {{ $revenusJour > 0 ? '+' : '' }}{{ number_format($revenusJour - ($revenusJourPrecedent ?? 0), 0, ',', ' ') }} vs hier
                            </small>
                        </div>
                        <div class="col-6">
                            <div class="metric-icon mb-2 text-danger">
                                <i class="fas fa-arrow-up fa-2x"></i>
                            </div>
                            <h4 class="text-danger">{{ number_format($depensesJour, 0, ',', ' ') }} FCFA</h4>
                            <p class="text-muted small mb-0">Dépenses</p>
                            <small class="text-danger">
                                {{ $depensesJour > ($depensesJourPrecedent ?? 0) ? '+' : '' }}{{ number_format($depensesJour - ($depensesJourPrecedent ?? 0), 0, ',', ' ') }} vs hier
                            </small>
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="text-center">
                        <h5 class="{{ $revenusJour - $depensesJour >= 0 ? 'text-success' : 'text-danger' }}">
                            <i class="fas fa-balance-scale me-2"></i>
                            Solde journalier: {{ number_format($revenusJour - $depensesJour, 0, ',', ' ') }} FCFA
                        </h5>
                        <small class="text-muted">
                            {{ $revenusJour - $depensesJour >= 0 ? 'Excédent' : 'Déficit' }} de la journée
                        </small>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card-pro glass-enhanced">
                <div class="p-3 border-bottom">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt text-primary me-2"></i>
                        Actions rapides
                    </h6>
                </div>
                <div class="p-3">
                    <div class="row g-3">
                        <div class="col-6">
                            <a href="{{ route('admin.sejours.create') }}" class="btn btn-gradient w-100 py-3 hover-lift">
                                <i class="fas fa-calendar-plus fa-2x mb-2"></i><br>
                                Nouveau séjour
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('admin.paiements.create') }}" class="btn btn-outline-success w-100 py-3 hover-lift">
                                <i class="fas fa-credit-card fa-2x mb-2"></i><br>
                                Paiement
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('admin.incidents.create') }}" class="btn btn-outline-warning w-100 py-3 hover-lift">
                                <i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>
                                Incident
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('admin.depenses.create') }}" class="btn btn-outline-info w-100 py-3 hover-lift">
                                <i class="fas fa-receipt fa-2x mb-2"></i><br>
                                Dépense
                            </a>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.clients.create') }}" class="btn btn-outline-secondary w-100 py-2">
                            <i class="fas fa-user-plus me-1"></i> Nouveau client
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Incidents Section -->
    @if($incidentsNonResolus->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card-pro alert-card">
                <div class="p-3 border-bottom bg-danger bg-opacity-10">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 text-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Incidents à traiter
                        </h6>
                        <div>
                            <span class="badge bg-danger">{{ $incidentsNonResolus->count() }}</span>
                            <button class="btn btn-sm btn-outline-danger ms-2" data-bs-toggle="collapse" data-bs-target="#incidentsTable">
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="collapse show" id="incidentsTable">
                    <div class="p-3">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle table-enhanced">
                                <thead>
                                    <tr>
                                        <th>Incident</th>
                                        <th>Logement</th>
                                        <th>Date</th>
                                        <th>Priorité</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($incidentsNonResolus as $incident)
                                    <tr>
                                        <td>
                                            <strong>{{ $incident->titre }}</strong>
                                            <br>
                                            <small class="text-muted">{{ Str::limit($incident->description, 50) }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $incident->logement->reference }}</span>
                                            <br>
                                            <small>{{ $incident->logement->residence->name }}</small>
                                        </td>
                                        <td>
                                            <small>{{ $incident->created_at->format('d/m H:i') }}</small>
                                            <br>
                                            <small class="text-muted">{{ $incident->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            @if($incident->priorite === 'haute')
                                                <span class="badge bg-danger">Haute</span>
                                            @elseif($incident->priorite === 'moyenne')
                                                <span class="badge bg-warning">Moyenne</span>
                                            @else
                                                <span class="badge bg-info">Basse</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($incident->status === 'ouvert')
                                                <span class="badge bg-danger">Ouvert</span>
                                            @elseif($incident->status === 'en_cours')
                                                <span class="badge bg-warning">En cours</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $incident->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.incidents.show', $incident) }}"
                                                   class="btn btn-outline-primary" data-bs-toggle="tooltip" title="Voir détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.incidents.edit', $incident) }}"
                                                   class="btn btn-outline-warning" data-bs-toggle="tooltip" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button class="btn btn-outline-success"
                                                        onclick="markResolved({{ $incident->id }})"
                                                        data-bs-toggle="tooltip" title="Marquer résolu">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('admin.incidents.index') }}" class="btn btn-outline-danger">
                                <i class="fas fa-list me-1"></i> Voir tous les incidents
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Charts Data
    const revenueExpenseChart = window.initChart('revenueExpenseChart', {
        type: 'line',
        data: {
            labels: {!! json_encode($monthsFormatted) !!},
            datasets: [
                {
                    label: 'Revenus',
                    data: {!! json_encode($allMonths->map(function($m) use ($revenusArray) {
                        return $revenusArray[$m] ?? 0;
                    })) !!},
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6
                },
                {
                    label: 'Dépenses',
                    data: {!! json_encode($allMonths->map(function($m) use ($depensesArray) {
                        return $depensesArray[$m] ?? 0;
                    })) !!},
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false,
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 20
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += new Intl.NumberFormat('fr-FR').format(context.parsed.y) + ' FCFA';
                            return label;
                        }
                    }
                }
            }
        }
    });

    const expenseCategoryChart = window.initChart('expenseCategoryChart', {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($depensesParCategorie->pluck('categorie')) !!},
            datasets: [{
                data: {!! json_encode($depensesParCategorie->pluck('total')) !!},
                backgroundColor: [
                    '#3b82f6', '#10b981', '#f59e0b',
                    '#ef4444', '#8b5cf6', '#06b6d4',
                    '#84cc16', '#f97316', '#8b5cf6'
                ],
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        font: {
                            size: 11
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${new Intl.NumberFormat('fr-FR').format(value)} FCFA (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });

    // Chart period buttons
    document.querySelectorAll('[data-period]').forEach(button => {
        button.addEventListener('click', function() {
            const period = this.dataset.period;

            // Update active state
            document.querySelectorAll('[data-period]').forEach(btn => {
                btn.classList.remove('active');
            });
            this.classList.add('active');

            // In a real app, this would fetch new data from the server
            // For now, we'll just show a notification
            console.log('Changing chart period to:', period + ' months');
        });
    });

    // Export pie chart button
    document.getElementById('exportPieChart').addEventListener('click', function() {
        const link = document.createElement('a');
        link.download = 'depenses-par-categorie-' + new Date().toISOString().split('T')[0] + '.png';
        link.href = document.getElementById('expenseCategoryChart').toDataURL();
        link.click();
    });

    // Mark incident as resolved
    function markResolved(incidentId) {
        if (confirm('Marquer cet incident comme résolu ?')) {
            fetch(`/admin/incidents/${incidentId}/resolve`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    }

    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush

<style>
    .responsive-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 1rem;
    }

    .metric-col {
        padding: 1rem;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.7);
        transition: transform 0.2s ease;
    }

    .metric-col:hover {
        transform: translateY(-2px);
        background: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .metric-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        color: white;
        font-size: 1.5rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .metric-value {
        font-weight: 700;
        color: #1e293b;
    }

    .kpi-card {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.92), rgba(255, 255, 255, 0.85));
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 16px;
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        height: 100%;
    }

    .kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }

    .kpi-card.primary::before { background: linear-gradient(90deg, #1a56db, #3b82f6); }
    .kpi-card.success::before { background: linear-gradient(90deg, #059669, #10b981); }
    .kpi-card.info::before { background: linear-gradient(90deg, #0e7490, #06b6d4); }
    .kpi-card.warning::before { background: linear-gradient(90deg, #d97706, #f59e0b); }

    .kpi-number {
        font-size: 2.25rem;
        font-weight: 800;
        color: #1e293b;
        line-height: 1;
        margin-bottom: 0.5rem;
        font-family: 'Inter', sans-serif;
    }

    .kpi-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        position: relative;
        overflow: hidden;
    }

    .kpi-trend {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .trend-up {
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .trend-down {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .badge-pill {
        border-radius: 20px;
        padding: 0.35em 0.85em;
        font-weight: 500;
        font-size: 0.75rem;
    }

    .glass-enhanced {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.92), rgba(255, 255, 255, 0.85));
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 16px;
    }

    .alert-card {
        border: 2px solid rgba(220, 38, 38, 0.1);
    }

    .hover-lift {
        transition: transform 0.2s ease;
    }

    .hover-lift:hover {
        transform: translateY(-2px);
    }

    .metric-icon {
        transition: transform 0.3s ease;
    }

    .metric-icon:hover {
        transform: scale(1.1);
    }

    .table-enhanced {
        border-collapse: separate;
        border-spacing: 0;
    }

    .table-enhanced thead th {
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
        font-weight: 600;
        color: #475569;
        padding: 0.75rem 1rem;
    }

    .table-enhanced tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-enhanced tbody tr:hover {
        background-color: #f8fafc;
    }

    .table-enhanced tbody td {
        padding: 0.75rem 1rem;
        vertical-align: middle;
    }

    /* Timeline styling */
    .activity-timeline {
        position: relative;
        padding-left: 24px;
    }

    .timeline-item {
        position: relative;
        padding-bottom: 1.5rem;
        border-left: 2px solid #e2e8f0;
        padding-left: 1.5rem;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-marker {
        position: absolute;
        left: -9px;
        top: 0;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .timeline-marker.entry-marker { background: #10b981; }
    .timeline-marker.payment-marker { background: #3b82f6; }
    .timeline-marker.incident-marker { background: #ef4444; }
    .timeline-marker.departure-marker { background: #f59e0b; }
    .timeline-marker.default-marker { background: #64748b; }

    .timeline-content {
        padding-top: 0.25rem;
    }

    @media (max-width: 768px) {
        .kpi-number {
            font-size: 1.75rem;
        }

        .metric-circle {
            width: 50px;
            height: 50px;
            font-size: 1.25rem;
        }

        .responsive-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .kpi-card {
            padding: 1rem;
        }
    }
</style>
