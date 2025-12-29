@extends('layouts.app')

@section('title', 'Dashboard Gestionnaire - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('page-title', 'Tableau de bord Gestionnaire')

@section('content')
<div class="container-fluid">
    <!-- KPIs simplifiés -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="stat-card card border-left-primary h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Logements
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalLogements }}</div>
                            <div class="mt-1 text-xs">
                                <span class="text-success">{{ $logementsOccupes }} occupés</span> •
                                <span class="text-primary">{{ $logementsLibres }} libres</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="stat-icon bg-primary text-white">
                                <i class="fas fa-home"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="stat-card card border-left-success h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Taux d'occupation
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $tauxOccupation }}%</div>
                            <div class="mt-2">
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" role="progressbar"
                                         style="width: {{ $tauxOccupation }}%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="stat-icon bg-success text-white">
                                <i class="fas fa-chart-line"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="stat-card card border-left-info h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Séjours actifs
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $sejoursActifs }}</div>
                            <div class="mt-1 text-xs">
                                <i class="fas fa-calendar-check text-info me-1"></i>
                                En cours
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="stat-icon bg-info text-white">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="stat-card card border-left-warning h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Finances (mois)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($revenusMois - $depensesMois, 0, ',', ' ') }} FCFA
                            </div>
                            <div class="mt-1 text-xs">
                                <span class="text-success">{{ number_format($revenusMois, 0, ',', ' ') }} revenus</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="stat-icon bg-warning text-white">
                                <i class="fas fa-coins"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Séjours à venir / se terminant -->
    <div class="row mb-4">
        <!-- Séjours à venir -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-info text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-calendar-plus me-2"></i>
                        Séjours à venir (7 jours)
                    </h6>
                </div>
                <div class="card-body">
                    @if($sejoursAvenir->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($sejoursAvenir as $sejour)
                                <a href="{{ route('admin.sejours.show', $sejour) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $sejour->client->firstname }} {{ $sejour->client->lastname }}</h6>
                                            <small class="text-muted">
                                                <i class="fas fa-home me-1"></i>{{ $sejour->logement->reference }} •
                                                <i class="fas fa-hotel me-1"></i>{{ $sejour->logement->residence->name }}
                                            </small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-primary">
                                                {{ \Carbon\Carbon::parse($sejour->date_entree)->format('d/m') }}
                                            </span>
                                            <div class="mt-1">
                                                <small class="text-muted">Entrée</small>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-2x text-muted mb-3"></i>
                            <p class="text-muted">Aucun séjour à venir</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Séjours se terminant -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-warning text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-calendar-minus me-2"></i>
                        Séjours se terminant (7 jours)
                    </h6>
                </div>
                <div class="card-body">
                    @if($sejoursFinissant->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($sejoursFinissant as $sejour)
                                <a href="{{ route('admin.sejours.show', $sejour) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $sejour->client->firstname }} {{ $sejour->client->lastname }}</h6>
                                            <small class="text-muted">
                                                <i class="fas fa-home me-1"></i>{{ $sejour->logement->reference }}
                                            </small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-warning text-dark">
                                                {{ \Carbon\Carbon::parse($sejour->date_sortie_prevue)->format('d/m') }}
                                            </span>
                                            <div class="mt-1">
                                                <small class="text-muted">Sortie prévue</small>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('admin.sejours.index') }}" class="btn btn-outline-primary btn-sm w-100">
                                <i class="fas fa-list me-1"></i> Voir tous les séjours
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-check fa-2x text-muted mb-3"></i>
                            <p class="text-muted">Aucun séjour se terminant</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Incidents non résolus -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 bg-danger text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Incidents à traiter
                    </h6>
                </div>
                <div class="card-body">
                    @if($incidentsNonResolus->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Incident</th>
                                        <th>Logement</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                        <th>Action</th>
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
                                                <small>{{ \Carbon\Carbon::parse($incident->created_at)->format('d/m H:i') }}</small>
                                            </td>
                                            <td>
                                                @if($incident->status === 'ouvert')
                                                    <span class="badge bg-danger">Ouvert</span>
                                                @elseif($incident->status === 'en_cours')
                                                    <span class="badge bg-warning">En cours</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.incidents.show', $incident) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.incidents.edit', $incident) }}" class="btn btn-sm btn-outline-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('admin.incidents.index') }}" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-list me-1"></i> Voir tous les incidents
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                            <p class="text-success">Aucun incident à traiter</p>
                            <a href="{{ route('admin.incidents.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i> Déclarer un incident
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-bolt me-2"></i> Actions rapides
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 col-6 mb-3">
                            <a href="{{ route('admin.sejours.create') }}" class="btn btn-outline-primary w-100 py-3">
                                <i class="fas fa-calendar-plus fa-2x mb-2"></i><br>
                                Nouveau séjour
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <a href="{{ route('admin.paiements.create') }}" class="btn btn-outline-success w-100 py-3">
                                <i class="fas fa-credit-card fa-2x mb-2"></i><br>
                                Enregistrer paiement
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <a href="{{ route('admin.depenses.create') }}" class="btn btn-outline-warning w-100 py-3">
                                <i class="fas fa-chart-line fa-2x mb-2"></i><br>
                                Ajouter dépense
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <a href="{{ route('admin.incidents.create') }}" class="btn btn-outline-danger w-100 py-3">
                                <i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>
                                Déclarer incident
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
