
@extends('layouts.app')

@section('title', 'Séjour #' . $sejour->id . ' - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('manager.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item"><a href="{{ route('manager.sejours.index') }}">Séjours</a></li>
<li class="breadcrumb-item active">Séjour #{{ $sejour->id }}</li>
@endsection

@section('page-title', 'Détails du Séjour')

@section('page-actions')
<div class="btn-group" role="group">
    @if($sejour->status === 'actif')
        <form action="{{ route('manager.sejours.cloturer', $sejour) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success"
                    onclick="return confirm('Clôturer ce séjour ? Le logement sera libéré.')">
                <i class="fas fa-door-closed me-1"></i> Clôturer
            </button>
        </form>
        <a href="{{ route('manager.paiements.create') }}?sejour_id={{ $sejour->id }}"
           class="btn btn-warning text-white">
            <i class="fas fa-money-bill-wave me-1"></i> Ajouter paiement
        </a>
    @endif
    <a href="{{ route('manager.incidents.create') }}?sejour_id={{ $sejour->id }}"
       class="btn btn-danger text-white">
        <i class="fas fa-exclamation-triangle me-1"></i> Déclarer incident
    </a>
</div>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Informations principales -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-info-circle me-2"></i>
                        Informations du séjour
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-user me-2"></i>Client
                            </h6>
                            <div class="mb-3">
                                <strong>Nom complet:</strong><br>
                                {{ $sejour->client->firstname }} {{ $sejour->client->lastname }}
                            </div>
                            <div class="mb-3">
                                <strong>Contact:</strong><br>
                                <i class="fas fa-phone me-2"></i>{{ $sejour->client->phone ?? 'Non renseigné' }}<br>
                                <i class="fas fa-envelope me-2"></i>{{ $sejour->client->email ?? 'Non renseigné' }}
                            </div>
                            <div class="mb-3">
                                <strong>CIN:</strong><br>
                                {{ $sejour->client->cin ?? 'Non renseigné' }}
                            </div>
                            <div class="mb-3">
                                <strong>Adresse:</strong><br>
                                {{ $sejour->client->adresse ?? 'Non renseignée' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-home me-2"></i>Logement
                            </h6>
                            <div class="mb-3">
                                <strong>Référence:</strong><br>
                                <span class="badge bg-secondary">{{ $sejour->logement->reference }}</span>
                            </div>
                            <div class="mb-3">
                                <strong>Résidence:</strong><br>
                                <i class="fas fa-hotel me-2"></i>{{ $sejour->logement->residence->name }}
                            </div>
                            <div class="mb-3">
                                <strong>Type:</strong> {{ $sejour->logement->type }}<br>
                                <strong>Surface:</strong> {{ $sejour->logement->surface ?? 'N/A' }} m²
                            </div>
                            <div class="mb-3">
                                <strong>Prix nuit:</strong><br>
                                {{ $sejour->logement->prix_nuit ? number_format($sejour->logement->prix_nuit, 0, ',', ' ') . ' FCFA' : 'Non défini' }}
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-calendar-alt me-2"></i>Dates
                            </h6>
                            <div class="row">
                                <div class="col-6">
                                    <div class="card border-success mb-3">
                                        <div class="card-body text-center">
                                            <h6 class="card-title text-success">Entrée</h6>
                                            <h4 class="mb-0">{{ \Carbon\Carbon::parse($sejour->date_entree)->format('d/m/Y') }}</h4>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($sejour->date_entree)->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card border-warning mb-3">
                                        <div class="card-body text-center">
                                            <h6 class="card-title text-warning">Sortie prévue</h6>
                                            <h4 class="mb-0">{{ \Carbon\Carbon::parse($sejour->date_sortie_prevue)->format('d/m/Y') }}</h4>
                                            @php
                                                $joursRestants = \Carbon\Carbon::parse($sejour->date_sortie_prevue)->diffInDays(now());
                                            @endphp
                                            <small class="text-{{ $joursRestants <= 2 ? 'danger' : 'muted' }}">
                                                {{ $joursRestants }} jour(s) restant(s)
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-tasks me-2"></i>Statut
                            </h6>
                            <div class="text-center">
                                @if($sejour->status === 'actif')
                                    <div class="alert alert-success" role="alert">
                                        <h4 class="alert-heading">
                                            <i class="fas fa-check-circle me-2"></i>Séjour Actif
                                        </h4>
                                        <p>Le séjour est en cours.</p>
                                        @if($sejour->date_sortie_effective)
                                            <hr>
                                            <p class="mb-0">
                                                <strong>Sortie effective:</strong><br>
                                                {{ \Carbon\Carbon::parse($sejour->date_sortie_effective)->format('d/m/Y') }}
                                            </p>
                                        @endif
                                    </div>
                                @else
                                    <div class="alert alert-secondary" role="alert">
                                        <h4 class="alert-heading">
                                            <i class="fas fa-door-closed me-2"></i>Séjour Clos
                                        </h4>
                                        <p>Ce séjour est terminé.</p>
                                        @if($sejour->date_sortie_effective)
                                            <hr>
                                            <p class="mb-0">
                                                <strong>Sortie effective:</strong><br>
                                                {{ \Carbon\Carbon::parse($sejour->date_sortie_effective)->format('d/m/Y') }}
                                            </p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($sejour->observations)
                    <hr>
                    <div class="mt-3">
                        <h6 class="text-primary">
                            <i class="fas fa-sticky-note me-2"></i>Observations
                        </h6>
                        <div class="alert alert-light border">
                            {{ $sejour->observations }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Paiements et incidents -->
        <div class="col-lg-4 mb-4">
            <!-- Paiements -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-success text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-money-bill-wave me-2"></i>
                        Paiements
                        <span class="badge bg-light text-dark float-end">
                            {{ $sejour->paiements->count() }}
                        </span>
                    </h6>
                </div>
                <div class="card-body">
                    @if($sejour->paiements->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($sejour->paiements as $paiement)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</h6>
                                            <small class="text-muted">
                                                {{ $paiement->mode_paiement }} • {{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}
                                            </small>
                                        </div>
                                        <span class="badge bg-light text-dark">
                                            #{{ $paiement->reference ?? 'N/A' }}
                                        </span>
                                    </div>
                                    @if($paiement->notes)
                                        <small class="text-muted d-block mt-1">
                                            <i class="fas fa-comment me-1"></i>{{ $paiement->notes }}
                                        </small>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-3 text-center">
                            <h5 class="{{ $sejour->paiements->sum('montant') > 0 ? 'text-success' : 'text-danger' }}">
                                Total: {{ number_format($sejour->paiements->sum('montant'), 0, ',', ' ') }} FCFA
                            </h5>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-money-bill-wave-slash fa-2x text-muted mb-3"></i>
                            <p class="text-muted">Aucun paiement enregistré</p>
                            <a href="{{ route('manager.paiements.create') }}?sejour_id={{ $sejour->id }}"
                               class="btn btn-success btn-sm">
                                <i class="fas fa-plus me-1"></i> Ajouter un paiement
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Incidents -->
            <div class="card shadow">
                <div class="card-header py-3 bg-danger text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Incidents
                        <span class="badge bg-light text-dark float-end">
                            {{ $sejour->incidents->count() }}
                        </span>
                    </h6>
                </div>
                <div class="card-body">
                    @if($sejour->incidents->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($sejour->incidents as $incident)
                                <a href="{{ route('manager.incidents.show', $incident) }}"
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $incident->titre }}</h6>
                                            <small class="text-muted">
                                                {{ \Carbon\Carbon::parse($incident->created_at)->format('d/m/Y H:i') }}
                                            </small>
                                        </div>
                                        <span class="badge {{ $incident->status === 'resolu' ? 'bg-success' : ($incident->status === 'en_cours' ? 'bg-warning' : 'bg-danger') }}">
                                            {{ $incident->status }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                            <p class="text-success">Aucun incident déclaré</p>
                        </div>
                    @endif
                    <div class="mt-3">
                        <a href="{{ route('manager.incidents.create') }}?sejour_id={{ $sejour->id }}"
                           class="btn btn-danger btn-sm w-100">
                            <i class="fas fa-plus me-1"></i> Déclarer un incident
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
