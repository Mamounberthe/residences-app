@extends('layouts.app')

@section('title', 'Mes Contrats')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('client.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item active">Mes Contrats</li>
@endsection

@section('page-title', 'Mes Contrats')
@section('page-subtitle', 'Gérez vos contrats de location')

@section('content')
<div class="container-fluid">
    <!-- Statistiques des contrats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Contrats
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $contrats->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-contract fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Signés
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $contrats->where('status', 'signe')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                En attente
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $contrats->where('status', 'en_attente_signature')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Actifs
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $contrats->where('status', 'signe')->where('date_fin', '>=', now())->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-home fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des contrats -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Liste de mes contrats</h6>
            <div>
                <button class="btn btn-sm btn-outline-primary" onclick="location.reload()">
                    <i class="fas fa-sync-alt"></i> Actualiser
                </button>
            </div>
        </div>
        <div class="card-body">
            @if($contrats->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" id="contratsTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Logement</th>
                                <th>Type</th>
                                <th>Période</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($contrats as $contrat)
                                <tr>
                                    <td>
                                        <strong>{{ $contrat->reference }}</strong>
                                        @if($contrat->chemin_pdf)
                                            <span class="badge badge-success ml-1">
                                                <i class="fas fa-file-pdf"></i> PDF
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $contrat->logement->reference }}<br>
                                        <small class="text-muted">{{ $contrat->logement->residence->name }}</small>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $contrat->type_contrat === 'standard' ? 'primary' : ($contrat->type_contrat === 'court_terme' ? 'info' : 'warning') }}">
                                            {{ ucfirst(str_replace('_', ' ', $contrat->type_contrat)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <small>
                                            {{ $contrat->date_debut->format('d/m/Y') }}<br>
                                            au {{ $contrat->date_fin->format('d/m/Y') }}
                                        </small>
                                    </td>
                                    <td>
                                        <strong>{{ $contrat->formatted_montant_total }}</strong>
                                    </td>
                                    <td>
                                        @switch($contrat->status)
                                            @case('brouillon')
                                                <span class="badge badge-secondary">Brouillon</span>
                                                @break
                                            @case('en_attente_signature')
                                                <span class="badge badge-warning">
                                                    <i class="fas fa-clock"></i> En attente
                                                </span>
                                                @break
                                            @case('signe')
                                                @if($contrat->is_expired)
                                                    <span class="badge badge-danger">Expiré</span>
                                                @else
                                                    <span class="badge badge-success">
                                                        <i class="fas fa-check"></i> Signé
                                                    </span>
                                                @endif
                                                @break
                                            @case('resilie')
                                                <span class="badge badge-danger">Résilié</span>
                                                @break
                                            @default
                                                <span class="badge badge-secondary">{{ $contrat->status }}</span>
                                        @endswitch
                                        
                                        @if($contrat->date_signature_client)
                                            <br><small class="text-success">
                                                <i class="fas fa-signature"></i> Signé le {{ $contrat->date_signature_client->format('d/m/Y') }}
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-toggle="dropdown">
                                                Actions
                                            </button>
                                            <div class="dropdown-menu">
                                                <a href="{{ route('client.contrats.show', $contrat) }}" class="dropdown-item">
                                                    <i class="fas fa-eye"></i> Voir les détails
                                                </a>
                                                
                                                @if($contrat->chemin_pdf)
                                                    <a href="{{ route('client.contrats.download', $contrat) }}" class="dropdown-item">
                                                        <i class="fas fa-download"></i> Télécharger PDF
                                                    </a>
                                                @endif
                                                
                                                @if($contrat->canBeSigned() && !$contrat->date_signature_client)
                                                    <a href="{{ route('client.contrats.sign', $contrat->hash_verification) }}" class="dropdown-item text-success">
                                                        <i class="fas fa-signature"></i> Signer le contrat
                                                    </a>
                                                @endif
                                                
                                                <a href="{{ route('contrats.verify', $contrat->hash_verification) }}" class="dropdown-item" target="_blank">
                                                    <i class="fas fa-qrcode"></i> Vérifier l'authenticité
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-file-contract fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun contrat trouvé</h5>
                    <p class="text-muted">Vous n'avez pas encore de contrats de location.</p>
                    <a href="{{ route('reservation.index') }}" class="btn btn-primary">
                                                <i class="fas fa-search"></i> Réserver un logement
                                            </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#contratsTable').DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.10.20/i18n/French.json"
            },
            pageLength: 10,
            responsive: true
        });
    });
</script>
@endpush
