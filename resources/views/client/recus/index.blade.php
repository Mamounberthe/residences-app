@extends('layouts.app')

@section('title', 'Mes Reçus')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('client.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item active">Mes Reçus</li>
@endsection

@section('page-title', 'Mes Reçus')
@section('page-subtitle', 'Consultez et téléchargez vos reçus de paiement')

@section('content')
<div class="container-fluid">
    <!-- Statistiques des reçus -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Reçus
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $recus->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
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
                                Valides
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $recus->where('status', 'valide')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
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
                                Total Payé
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($recus->where('status', 'valide')->sum('montant'), 0, ',', ' ') }} FCFA</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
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
                                Ce mois
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $recus->where('status', 'valide')->where('date_paiement', '>=', now()->startOfMonth())->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filtres</h6>
        </div>
        <div class="card-body">
            <form id="filterForm" class="row">
                <div class="col-md-3">
                    <label for="type_recu" class="form-label">Type de reçu</label>
                    <select class="form-control" id="type_recu" name="type_recu">
                        <option value="">Tous les types</option>
                        <option value="acompte">Acompte</option>
                        <option value="solde">Solde</option>
                        <option value="caution">Caution</option>
                        <option value="remboursement">Remboursement</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Statut</label>
                    <select class="form-control" id="status" name="status">
                        <option value="">Tous les statuts</option>
                        <option value="valide">Valides</option>
                        <option value="brouillon">Brouillons</option>
                        <option value="annule">Annulés</option>
                        <option value="rembourse">Remboursés</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="date_debut" class="form-label">Date début</label>
                    <input type="date" class="form-control" id="date_debut" name="date_debut">
                </div>
                <div class="col-md-2">
                    <label for="date_fin" class="form-label">Date fin</label>
                    <input type="date" class="form-control" id="date_fin" name="date_fin">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="btn-group w-100">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Filtrer
                        </button>
                        <button type="button" id="clearFilters" class="btn btn-secondary">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des reçus -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Liste de mes reçus</h6>
            <div>
                <button class="btn btn-sm btn-outline-primary" onclick="location.reload()">
                    <i class="fas fa-sync-alt"></i> Actualiser
                </button>
            </div>
        </div>
        <div class="card-body">
            @if($recus->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" id="recusTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Mode</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recus as $recu)
                                <tr>
                                    <td>
                                        <strong>{{ $recu->reference }}</strong>
                                        @if($recu->has_pdf)
                                            <span class="badge badge-success ml-1">
                                                <i class="fas fa-file-pdf"></i> PDF
                                            </span>
                                        @endif
                                        @if($recu->envoye_par_email)
                                            <span class="badge badge-info ml-1">
                                                <i class="fas fa-envelope"></i> Email
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $recu->type_recu === 'acompte' ? 'primary' : ($recu->type_recu === 'solde' ? 'success' : ($recu->type_recu === 'caution' ? 'warning' : 'info')) }}">
                                            {{ ucfirst($recu->type_recu) }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $recu->date_paiement->format('d/m/Y') }}
                                        @if($recu->periode)
                                            <br><small class="text-muted">{{ $recu->periode }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <strong class="text-success">{{ $recu->formatted_montant }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge badge-light text-dark">
                                            {{ ucfirst($recu->mode_paiement) }}
                                        </span>
                                    </td>
                                    <td>
                                        @switch($recu->status)
                                            @case('brouillon')
                                                <span class="badge badge-secondary">Brouillon</span>
                                                @break
                                            @case('valide')
                                                <span class="badge badge-success">
                                                    <i class="fas fa-check"></i> Valide
                                                </span>
                                                @break
                                            @case('annule')
                                                <span class="badge badge-danger">Annulé</span>
                                                @break
                                            @case('rembourse')
                                                <span class="badge badge-warning">Remboursé</span>
                                                @break
                                            @default
                                                <span class="badge badge-secondary">{{ $recu->status }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-toggle="dropdown">
                                                Actions
                                            </button>
                                            <div class="dropdown-menu">
                                                <a href="{{ route('client.recus.show', $recu) }}" class="dropdown-item">
                                                    <i class="fas fa-eye"></i> Voir les détails
                                                </a>
                                                
                                                @if($recu->has_pdf)
                                                    <a href="{{ route('client.recus.download', $recu) }}" class="dropdown-item">
                                                        <i class="fas fa-download"></i> Télécharger PDF
                                                    </a>
                                                @endif
                                                
                                                <a href="{{ route('recus.verify', $recu->hash_verification) }}" class="dropdown-item" target="_blank">
                                                    <i class="fas fa-qrcode"></i> Vérifier l'authenticité
                                                </a>
                                                
                                                @if($recu->canBeShared())
                                                    <button type="button" class="dropdown-item share-whatsapp" data-recu-id="{{ $recu->id }}">
                                                        <i class="fab fa-whatsapp"></i> Partager WhatsApp
                                                    </button>
                                                @endif
                                                
                                                @if($recu->has_pdf && !$recu->envoye_par_email)
                                                    <button type="button" class="dropdown-item send-email" data-recu-id="{{ $recu->id }}">
                                                        <i class="fas fa-envelope"></i> Envoyer par email
                                                    </button>
                                                @endif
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
                    <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun reçu trouvé</h5>
                    <p class="text-muted">Vous n'avez pas encore de reçus de paiement.</p>
                    <a href="{{ route('client.paiements.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Déclarer un paiement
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
    $('#recusTable').DataTable({
        language: {
            url: "//cdn.datatables.net/plug-ins/1.10.20/i18n/French.json"
        },
        pageLength: 10,
        responsive: true
    });

    // Gestion des filtres
    $('#filterForm').on('submit', function(e) {
        e.preventDefault();
        applyFilters();
    });

    $('#clearFilters').on('click', function() {
        $('#filterForm')[0].reset();
        applyFilters();
    });

    function applyFilters() {
        const formData = $('#filterForm').serialize();
        // Recharger la page avec les filtres
        window.location.href = '{{ route('client.recus.index') }}?' + formData;
    }

    // Partage WhatsApp
    $('.share-whatsapp').on('click', function() {
        const recuId = $(this).data('recu-id');
        
        $.ajax({
            url: `/client/recus/${recuId}/share-whatsapp`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    window.open(response.whatsapp_url, '_blank');
                    // Actualiser la page pour mettre à jour le statut de partage
                    setTimeout(() => location.reload(), 2000);
                } else {
                    alert('Erreur : ' + response.message);
                }
            },
            error: function(xhr) {
                const error = xhr.responseJSON ? xhr.responseJSON.error : 'Erreur lors du partage';
                alert(error);
            }
        });
    });

    // Envoi email
    $('.send-email').on('click', function() {
        const recuId = $(this).data('recu-id');
        
        if (confirm('Envoyer ce reçu par email ?')) {
            $.ajax({
                url: `/client/recus/${recuId}/send-email`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        alert('Erreur : ' + response.message);
                    }
                },
                error: function(xhr) {
                    const error = xhr.responseJSON ? xhr.responseJSON.error : 'Erreur lors de l\'envoi';
                    alert(error);
                }
            });
        }
    });
});
</script>
@endpush
