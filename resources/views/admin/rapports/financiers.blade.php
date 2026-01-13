@extends('layouts.app')

@section('title', 'Rapports Financiers')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item"><a href="{{ route('admin.rapports.index') }}">Rapports</a></li>
<li class="breadcrumb-item active">Financiers</li>
@endsection

@section('page-title', 'Rapports Financiers')
@section('page-subtitle', 'Analyse détaillée des revenus et paiements')

@section('content')
<div class="container-fluid">
    <!-- Statistiques financières -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Revenus
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_revenus'], 0, ',', ' ') }} FCFA</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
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
                                Revenus Mois
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['revenus_mois'], 0, ',', ' ') }} FCFA</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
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
                                Moyenne Paiement
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['moyenne_paiement'], 0, ',', ' ') }} FCFA</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Nb Paiements
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['nombre_paiements'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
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
                    <h6 class="m-0 font-weight-bold text-primary">Revenus Mensuels (12 derniers mois)</h6>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition par Mode de Paiement</h6>
                </div>
                <div class="card-body">
                    <canvas id="paymentTypesChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top clients -->
    <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Top Clients par Dépenses</h6>
            <button class="btn btn-sm btn-outline-primary" onclick="exportReport('paiements')">
                <i class="fas fa-download"></i> Exporter
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Total Dépensé</th>
                            <th>Nb Paiements</th>
                            <th>Moyenne</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topClients as $client)
                            <tr>
                                <td>{{ $client->nom_complet ?? $client->nom . ' ' . $client->prenom }}</td>
                                <td>{{ number_format($client->paiements_sum_montant, 0, ',', ' ') }} FCFA</td>
                                <td>{{ $client->paiements_count ?? 0 }}</td>
                                <td>{{ number_format(($client->paiements_sum_montant / max($client->paiements_count, 1)), 0, ',', ' ') }} FCFA</td>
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
    // Graphique des revenus mensuels
    var revenueCtx = document.getElementById('revenueChart').getContext('2d');
    var monthlyRevenus = @json($monthlyRevenus);
    
    var months = monthlyRevenus.map(item => item.month);
    var revenues = monthlyRevenus.map(item => parseFloat(item.total));
    var counts = monthlyRevenus.map(item => item.count);
    
    new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Revenus (FCFA)',
                data: revenues,
                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                borderColor: 'rgb(75, 192, 192)',
                borderWidth: 1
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
                            return value.toLocaleString() + ' FCFA';
                        }
                    }
                }
            }
        }
    });

    // Graphique des types de paiement
    var paymentTypesCtx = document.getElementById('paymentTypesChart').getContext('2d');
    var paymentTypes = @json($paymentTypes);
    
    new Chart(paymentTypesCtx, {
        type: 'doughnut',
        data: {
            labels: paymentTypes.map(item => item.mode_paiement),
            datasets: [{
                data: paymentTypes.map(item => parseFloat(item.total)),
                backgroundColor: [
                    'rgba(255, 99, 132, 0.6)',
                    'rgba(54, 162, 235, 0.6)',
                    'rgba(255, 206, 86, 0.6)',
                    'rgba(75, 192, 192, 0.6)',
                    'rgba(153, 102, 255, 0.6)'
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

function exportReport(type) {
    window.location.href = `/admin/rapports/export?type=${type}`;
}
</script>
@endpush
