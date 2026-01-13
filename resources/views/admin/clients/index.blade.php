@extends('layouts.app')

@section('title', 'Gestion des Clients')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item active">Clients</li>
@endsection

@section('page-title', 'Gestion des Clients')
@section('page-subtitle', 'Consultez et gérez tous les clients')

@section('content')
<div class="container-fluid">
    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Clients
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ App\Models\Client::count() }}</div>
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
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ App\Models\Client::where('statut', 'actif')->count() }}</div>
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
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ App\Models\Client::where('created_at', '>=', now()->startOfMonth())->count() }}</div>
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
                                Contrats Actifs
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ App\Models\Contrat::where('status', 'signe')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-contract fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary btn-block">
                        <i class="fas fa-plus"></i> Nouveau Client
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('admin.clients.export') }}" class="btn btn-success btn-block">
                        <i class="fas fa-download"></i> Exporter CSV
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('admin.clients.dashboard') }}" class="btn btn-info btn-block">
                        <i class="fas fa-chart-bar"></i> Statistiques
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

    <!-- Liste des clients -->
    <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Liste des Clients</h6>
            <div class="d-flex">
                <input type="text" id="searchInput" class="form-control mr-2" placeholder="Rechercher..." style="width: 200px;">
                <select class="form-control" id="filterStatus" style="width: 150px;">
                    <option value="">Tous les statuts</option>
                    <option value="actif">Actifs</option>
                    <option value="inactif">Inactifs</option>
                    <option value="suspendu">Suspendus</option>
                </select>
            </div>
        </div>
        <div class="card-body">
            @if($clients->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" id="clientsTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Photo</th>
                                <th>Nom Complet</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>CIN</th>
                                <th>Statut</th>
                                <th>Contrats</th>
                                <th>Séjours</th>
                                <th>Date Création</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clients as $client)
                                <tr>
                                    <td>{{ $client->id }}</td>
                                    <td>
                                        @if($client->photo)
                                            <img src="{{ $client->photo_url }}" alt="Photo" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <span class="text-white font-weight-bold">{{ substr($client->prenom, 0, 1) }}{{ substr($client->nom, 0, 1) }}</span>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $client->nom_complet }}</strong>
                                        @if($client->profession)
                                            <br><small class="text-muted">{{ $client->profession }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="mailto:{{ $client->email }}" class="text-decoration-none">
                                            {{ $client->email }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="tel:{{ $client->telephone }}" class="text-decoration-none">
                                            {{ $client->formatted_telephone }}
                                        </a>
                                    </td>
                                    <td><code>{{ $client->cin }}</code></td>
                                    <td>
                                        <span class="badge badge-{{ $client->statut === 'actif' ? 'success' : ($client->statut === 'inactif' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($client->statut) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary">{{ $client->contrats->count() }}</span>
                                        @if($client->nombre_contrats_actifs > 0)
                                            <small class="text-success d-block">{{ $client->nombre_contrats_actifs }} actifs</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-info">{{ $client->sejours->count() }}</span>
                                        @if($client->nombre_sejours_actifs > 0)
                                            <small class="text-success d-block">{{ $client->nombre_sejours_actifs }} actifs</small>
                                        @endif
                                    </td>
                                    <td>{{ $client->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-toggle="dropdown">
                                                Actions
                                            </button>
                                            <div class="dropdown-menu">
                                                <a href="{{ route('admin.clients.show', $client) }}" class="dropdown-item">
                                                    <i class="fas fa-eye"></i> Voir les détails
                                                </a>
                                                <a href="{{ route('admin.clients.edit', $client) }}" class="dropdown-item">
                                                    <i class="fas fa-edit"></i> Modifier
                                                </a>
                                                <a href="{{ route('admin.clients.documents', $client) }}" class="dropdown-item">
                                                    <i class="fas fa-file"></i> Documents
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <button type="button" class="dropdown-item toggle-status" data-client-id="{{ $client->id }}">
                                                    <i class="fas fa-toggle-on"></i> Changer statut
                                                </button>
                                                <a href="#" class="dropdown-item text-danger delete-client" data-client-id="{{ $client->id }}">
                                                    <i class="fas fa-trash"></i> Supprimer
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $clients->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun client trouvé</h5>
                    <p class="text-muted">Commencez par ajouter votre premier client.</p>
                    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Ajouter un client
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
    $('#clientsTable').DataTable({
        language: {
            url: "//cdn.datatables.net/plug-ins/1.10.20/i18n/French.json"
        },
        pageLength: 10,
        responsive: true
    });

    // Recherche en temps réel
    $('#searchInput').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#clientsTable tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // Filtre par statut
    $('#filterStatus').on('change', function() {
        var status = $(this).val();
        if (status === '') {
            $('#clientsTable tbody tr').show();
        } else {
            $('#clientsTable tbody tr').filter(function() {
                $(this).toggle($(this).find('.badge').text().toLowerCase().indexOf(status) > -1);
            });
        }
    });

    // Toggle statut
    $('.toggle-status').on('click', function() {
        var clientId = $(this).data('client-id');
        var button = $(this);
        
        $.ajax({
            url: `/admin/clients/${clientId}/toggle-status`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert('Erreur : ' + response.message);
                }
            },
            error: function(xhr) {
                const error = xhr.responseJSON ? xhr.responseJSON.error : 'Erreur lors du changement de statut';
                alert(error);
            }
        });
    });

    // Suppression
    $('.delete-client').on('click', function() {
        var clientId = $(this).data('client-id');
        
        if (confirm('Êtes-vous sûr de vouloir supprimer ce client ? Cette action est irréversible.')) {
            $.ajax({
                url: `/admin/clients/${clientId}`,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Erreur : ' + response.message);
                    }
                },
                error: function(xhr) {
                    const error = xhr.responseJSON ? xhr.responseJSON.error : 'Erreur lors de la suppression';
                    alert(error);
                }
            });
        }
    });
});
</script>
@endpush
