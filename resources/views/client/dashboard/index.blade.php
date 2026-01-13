@extends('layouts.app')

@section('title', 'Tableau de Bord Client')

@section('breadcrumb')
<li class="breadcrumb-item active">Tableau de bord</li>
@endsection

@section('page-title', 'Bienvenue, {{ auth()->user()->name }} !')
@section('page-subtitle', 'Gérez votre espace client')

@section('content')
<div class="container-fluid">
    <!-- Messages d'alerte -->
    @if($evenementsAVenir->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                @foreach($evenementsAVenir as $evenement)
                    <div class="alert alert-{{ $evenement['urgence'] === 'high' ? 'danger' : 'warning' }} alert-dismissible fade show" role="alert">
                        <i class="{{ $evenement['icone'] }}"></i>
                        <strong>{{ $evenement['titre'] }} :</strong> {{ $evenement['description'] }}
                        <a href="{{ $evenement['lien'] }}" class="alert-link ml-2">Voir détails</a>
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Statistiques principales -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Contrats Actifs
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['contrats_actifs'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-contract fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <div class="progress progress-sm mt-3">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $stats['contrats_total'] > 0 ? ($stats['contrats_actifs'] / $stats['contrats_total']) * 100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Reçus Valides
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['recus_valides'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Dépenses Mois
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_depense'], 0, ',', ' ') }} FCFA</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Incidents Ouverts
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['incidents_ouverts'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Séjours actifs -->
    @if($sejoursActifs->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-home"></i> Mes Séjours Actifs
                        </h6>
                        <span class="badge badge-primary">{{ $sejoursActifs->count() }} séjour(s)</span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($sejoursActifs as $sejour)
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card border-left-info h-100">
                                        <div class="card-body">
                                            <h6 class="card-title">{{ $sejour->logement->reference }}</h6>
                                            <p class="card-text text-muted">
                                                <small>{{ $sejour->logement->residence->name }}</small>
                                            </p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    Du {{ $sejour->date_entree->format('d/m/Y') }} au {{ $sejour->date_sortie_prevue->format('d/m/Y') }}
                                                </small>
                                                <span class="badge badge-success">Actif</span>
                                            </div>
                                            <a href="#" class="btn btn-sm btn-outline-primary mt-2">
                                                <i class="fas fa-eye"></i> Détails
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <!-- Contrats récents -->
        <div class="col-xl-6 col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-file-contract"></i> Contrats Récents
                    </h6>
                    <a href="{{ route('client.contrats.index') }}" class="btn btn-sm btn-outline-primary">
                        Voir tout
                    </a>
                </div>
                <div class="card-body">
                    @if($contratsRecents->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Référence</th>
                                        <th>Type</th>
                                        <th>Statut</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($contratsRecents as $contrat)
                                        <tr>
                                            <td>
                                                <strong>{{ $contrat->reference }}</strong>
                                                @if($contrat->chemin_pdf)
                                                    <span class="badge badge-success ml-1">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $contrat->type_contrat === 'standard' ? 'primary' : 'info' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $contrat->type_contrat)) }}
                                                </span>
                                            </td>
                                            <td>
                                                @switch($contrat->status)
                                                    @case('signe')
                                                        @if($contrat->is_expired)
                                                            <span class="badge badge-danger">Expiré</span>
                                                        @else
                                                            <span class="badge badge-success">Signé</span>
                                                        @endif
                                                        @break
                                                    @case('en_attente_signature')
                                                        <span class="badge badge-warning">En attente</span>
                                                        @break
                                                    @default
                                                        <span class="badge badge-secondary">{{ $contrat->status }}</span>
                                                @endswitch
                                            </td>
                                            <td>{{ $contrat->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <a href="{{ route('client.contrats.show', $contrat) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <p class="text-muted">Aucun contrat trouvé</p>
                            <a href="{{ route('reservation.index') }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Réserver un logement
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Reçus récents -->
        <div class="col-xl-6 col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-receipt"></i> Reçus Récents
                    </h6>
                    <a href="{{ route('client.recus.index') }}" class="btn btn-sm btn-outline-primary">
                        Voir tout
                    </a>
                </div>
                <div class="card-body">
                    @if($recusRecents->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Référence</th>
                                        <th>Type</th>
                                        <th>Montant</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recusRecents as $recu)
                                        <tr>
                                            <td>
                                                <strong>{{ $recu->reference }}</strong>
                                                @if($recu->has_pdf)
                                                    <span class="badge badge-success ml-1">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $recu->type_recu === 'acompte' ? 'primary' : ($recu->type_recu === 'solde' ? 'success' : 'warning') }}">
                                                    {{ ucfirst($recu->type_recu) }}
                                                </span>
                                            </td>
                                            <td class="text-success font-weight-bold">{{ $recu->formatted_montant }}</td>
                                            <td>{{ $recu->date_paiement->format('d/m/Y') }}</td>
                                            <td>
                                                <a href="{{ route('client.recus.show', $recu) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <p class="text-muted">Aucun reçu trouvé</p>
                            <a href="{{ route('client.paiements.create') }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Déclarer un paiement
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Graphique des paiements -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-line"></i> Évolution des Paiements (6 derniers mois)
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="paiementsChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Incidents récents -->
    @if($incidentsRecents->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-exclamation-triangle"></i> Incidents Récents
                        </h6>
                        <a href="{{ route('client.incidents.index') }}" class="btn btn-sm btn-outline-primary">
                            Voir tout
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Titre</th>
                                        <th>Logement</th>
                                        <th>Statut</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($incidentsRecents as $incident)
                                        <tr>
                                            <td>{{ $incident->titre }}</td>
                                            <td>{{ $incident->logement->reference }}</td>
                                            <td>
                                                <span class="badge badge-{{ $incident->status === 'ouvert' ? 'warning' : ($incident->status === 'en_cours' ? 'info' : 'success') }}">
                                                    {{ ucfirst($incident->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $incident->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Graphique des paiements
    const ctx = document.getElementById('paiementsChart').getContext('2d');
    
    const paiementsData = @json($graphiquePaiements);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: paiementsData.map(item => item.mois),
            datasets: [{
                label: 'Montant des paiements (FCFA)',
                data: paiementsData.map(item => item.montant),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString('fr-FR') + ' FCFA';
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += context.parsed.y.toLocaleString('fr-FR') + ' FCFA';
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });

    // Auto-rafraîchissement des statistiques toutes les 30 secondes
    setInterval(function() {
        $.ajax({
            url: '{{ route("client.dashboard.stats") }}',
            method: 'GET',
            success: function(data) {
                // Mettre à jour les statistiques si nécessaire
                console.log('Statistiques mises à jour');
            }
        });
    }, 30000);
});
</script>
@endpush
