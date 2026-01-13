@extends('layouts.app')

@section('title', 'Taux d\'Occupation')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item"><a href="{{ route('admin.rapports.index') }}">Rapports</a></li>
<li class="breadcrumb-item active">Occupation</li>
@endsection

@section('page-title', 'Taux d\'Occupation')
@section('page-subtitle', 'Analyse de l\'occupation des logements')

@section('content')
<div class="container-fluid">
    <!-- Statistiques d'occupation -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Logements
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_logements'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-home fa-2x text-gray-300"></i>
                        </div>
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
                                Logements Occupés
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['logements_occupes'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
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
                                Logements Disponibles
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['logements_disponibles'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-door-open fa-2x text-gray-300"></i>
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
                                Taux d'Occupation
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['taux_occupation'], 1) }}%</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="row mb-4">
        <div class="col-xl-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Tendance d'Occupation (6 derniers mois)</h6>
                </div>
                <div class="card-body">
                    <canvas id="occupationTrendChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition par Résidence</h6>
                </div>
                <div class="card-body">
                    <canvas id="residenceChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Occupation par résidence -->
    <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Détail par Résidence</h6>
            <div class="text-muted">
                <small>Durée moyenne de séjour: {{ number_format($avgSejourDuration, 1) }} jours</small>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Résidence</th>
                            <th>Total Logements</th>
                            <th>Logements Occupés</th>
                            <th>Logements Disponibles</th>
                            <th>Taux d'Occupation</th>
                            <th>Progression</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($occupationByResidence as $residence)
                            <tr>
                                <td>{{ $residence->residence ?? 'Non spécifiée' }}</td>
                                <td>{{ $residence->total_logements }}</td>
                                <td>{{ $residence->logements_occupes }}</td>
                                <td>{{ $residence->total_logements - $residence->logements_occupes }}</td>
                                <td>
                                    @if($residence->total_logements > 0)
                                        {{ number_format(($residence->logements_occupes / $residence->total_logements) * 100, 1) }}%
                                    @else
                                        0%
                                    @endif
                                </td>
                                <td>
                                    @if($residence->total_logements > 0)
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-{{ ($residence->logements_occupes / $residence->total_logements) * 100 >= 75 ? 'success' : (($residence->logements_occupes / $residence->total_logements) * 100 >= 50 ? 'warning' : 'danger') }}" 
                                                 style="width: {{ ($residence->logements_occupes / $residence->total_logements) * 100 }}%">
                                                {{ number_format(($residence->logements_occupes / $residence->total_logements) * 100, 1) }}%
                                            </div>
                                        </div>
                                    @else
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-secondary" style="width: 100%">
                                                N/A
                                            </div>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Graphique de tendance d'occupation
    var trendCtx = document.getElementById('occupationTrendChart').getContext('2d');
    var occupationTrend = @json($occupationTrend);
    
    var months = occupationTrend.map(item => item.month);
    var counts = occupationTrend.map(item => item.count);
    
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Nouveaux Séjours',
                data: counts,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Graphique par résidence
    var residenceCtx = document.getElementById('residenceChart').getContext('2d');
    var occupationByResidence = @json($occupationByResidence);
    
    new Chart(residenceCtx, {
        type: 'pie',
        data: {
            labels: occupationByResidence.map(item => item.residence || 'Non spécifiée'),
            datasets: [{
                data: occupationByResidence.map(item => item.logements_occupes),
                backgroundColor: [
                    'rgba(255, 99, 132, 0.6)',
                    'rgba(54, 162, 235, 0.6)',
                    'rgba(255, 206, 86, 0.6)',
                    'rgba(75, 192, 192, 0.6)',
                    'rgba(153, 102, 255, 0.6)',
                    'rgba(255, 159, 64, 0.6)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
@endpush
