@extends('layouts.app')

@section('title', 'Dashboard Clients')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item"><a href="{{ route('admin.clients.index') }}">Clients</a></li>
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('page-title', 'Dashboard Clients')
@section('page-subtitle', 'Statistiques et analyses des clients')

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
                                Clients Actifs
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['clients_actifs'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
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
                                Nouveaux ce mois
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['nouveau_clients_mois'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-plus fa-2x text-gray-300"></i>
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
                                Taux d'activité
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                @if($stats['total_clients'] > 0)
                                    {{ round(($stats['clients_actifs'] / $stats['total_clients']) * 100, 1) }}%
                                @else
                                    0%
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-pie fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Clients récents -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Clients Récents</h6>
                </div>
                <div class="card-body">
                    @if($recentClients->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentClients as $client)
                                        <tr>
                                            <td>{{ $client->nom_complet ?? $client->nom . ' ' . $client->prenom }}</td>
                                            <td>{{ $client->email }}</td>
                                            <td>{{ $client->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <span class="badge badge-{{ $client->statut === 'actif' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($client->statut) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">Aucun client récent.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Nationalités -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition par Nationalité</h6>
                </div>
                <div class="card-body">
                    @if($clientsByNationality->count() > 0)
                        @foreach($clientsByNationality as $nationality)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span>{{ $nationality->nationalite ?? 'Non spécifiée' }}</span>
                                <div>
                                    <span class="badge badge-primary">{{ $nationality->count }}</span>
                                    <div class="progress ml-2" style="width: 100px; height: 8px;">
                                        <div class="progress-bar bg-primary" style="width: {{ ($nationality->count / $stats['total_clients']) * 100 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">Aucune donnée disponible.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ route('admin.clients.index') }}" class="btn btn-primary btn-block">
                                <i class="fas fa-list"></i> Liste des clients
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.clients.create') }}" class="btn btn-success btn-block">
                                <i class="fas fa-plus"></i> Nouveau client
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.clients.export') }}" class="btn btn-info btn-block">
                                <i class="fas fa-download"></i> Exporter CSV
                            </a>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-secondary btn-block" onclick="location.reload()">
                                <i class="fas fa-sync-alt"></i> Actualiser
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-refresh toutes les 30 secondes
    setInterval(function() {
        location.reload();
    }, 30000);
});
</script>
@endpush
