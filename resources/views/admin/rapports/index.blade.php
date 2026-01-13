@extends('layouts.app')

@section('title', 'Rapports Généraux')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item active">Rapports</li>
@endsection

@section('page-title', 'Rapports Généraux')
@section('page-subtitle', 'Vue d\'ensemble de l\'activité du système')

@section('content')
<div class="container-fluid">
    <!-- Statistiques principales -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Clients
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_clients'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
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
                                Total Contrats
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_contrats'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-contract fa-2x text-gray-300"></i>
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
                                Total Séjours
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_sejours'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-bed fa-2x text-gray-300"></i>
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
                                Total Paiements
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_paiements'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Activité récente -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Activité Aujourd'hui</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="h4 mb-0 font-weight-bold text-primary">{{ $recentActivity['new_clients_today'] }}</div>
                            <div class="small text-gray-500">Nouveaux clients</div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="h4 mb-0 font-weight-bold text-success">{{ $recentActivity['new_contrats_today'] }}</div>
                            <div class="small text-gray-500">Nouveaux contrats</div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="h4 mb-0 font-weight-bold text-info">{{ $recentActivity['new_sejours_today'] }}</div>
                            <div class="small text-gray-500">Nouveaux séjours</div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="h4 mb-0 font-weight-bold text-warning">{{ $recentActivity['payments_today'] }}</div>
                            <div class="small text-gray-500">Paiements</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Tendances Mensuelles (6 derniers mois)</h6>
                </div>
                <div class="card-body">
                    <canvas id="trendsChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Actions Rapides</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ route('admin.rapports.financiers') }}" class="btn btn-primary btn-block">
                        <i class="fas fa-chart-line"></i> Rapports Financiers
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('admin.rapports.occupation') }}" class="btn btn-success btn-block">
                        <i class="fas fa-home"></i> Taux d'Occupation
                    </a>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-info btn-block" onclick="exportReport('clients')">
                        <i class="fas fa-download"></i> Exporter Clients
                    </button>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-warning btn-block" onclick="exportReport('contrats')">
                        <i class="fas fa-download"></i> Exporter Contrats
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Graphique des tendances
    var ctx = document.getElementById('trendsChart').getContext('2d');
    var clientsData = @json($monthlyTrends['clients_last_6_months']);
    var contratsData = @json($monthlyTrends['contrats_last_6_months']);
    
    var months = clientsData.map(item => item.month);
    var clientsCounts = clientsData.map(item => item.count);
    var contratsCounts = contratsData.map(item => item.count);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Clients',
                data: clientsCounts,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }, {
                label: 'Contrats',
                data: contratsCounts,
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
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
});

function exportReport(type) {
    window.location.href = `/admin/rapports/export?type=${type}`;
}
</script>
@endpush
