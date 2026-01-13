@extends('layouts.app')

@section('title', 'Détails du Client - ' . $client->nom_complet)

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item"><a href="{{ route('admin.clients.index') }}">Clients</a></li>
<li class="breadcrumb-item active">{{ $client->nom_complet }}</li>
@endsection

@section('page-title', 'Détails du Client')
@section('page-subtitle', 'Informations complètes sur {{ $client->nom_complet }}')

@section('content')
<div class="container-fluid">
    <!-- Actions rapides -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-primary btn-block">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('admin.clients.documents', $client) }}" class="btn btn-info btn-block">
                        <i class="fas fa-file"></i> Documents
                    </a>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-warning btn-block toggle-status" data-client-id="{{ $client->id }}">
                        <i class="fas fa-toggle-on"></i> Changer statut
                    </button>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-danger btn-block delete-client" data-client-id="{{ $client->id }}">
                        <i class="fas fa-trash"></i> Supprimer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations principales -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Photo et Statut</h6>
                </div>
                <div class="card-body text-center">
                    @if($client->photo)
                        <img src="{{ $client->photo_url }}" alt="Photo du client" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 150px; height: 150px;">
                            <span class="text-white font-weight-bold" style="font-size: 3rem;">{{ substr($client->prenom, 0, 1) }}{{ substr($client->nom, 0, 1) }}</span>
                        </div>
                    @endif
                    
                    <h5>{{ $client->nom_complet }}</h5>
                    <p class="text-muted">{{ $client->profession ?? 'Non spécifié' }}</p>
                    
                    <span class="badge badge-{{ $client->statut === 'actif' ? 'success' : ($client->statut === 'inactif' ? 'warning' : 'danger') }} badge-lg">
                        {{ ucfirst($client->statut) }}
                    </span>
                    
                    <div class="mt-3">
                        <small class="text-muted">
                            Client depuis {{ $client->created_at->diffForHumans() }}
                        </small>
                    </div>
                </div>
            </div>

            <!-- Informations de contact -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Contact</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Email:</strong><br>
                        <a href="mailto:{{ $client->email }}">{{ $client->email }}</a>
                    </div>
                    <div class="mb-3">
                        <strong>Téléphone:</strong><br>
                        <a href="tel:{{ $client->telephone }}">{{ $client->formatted_telephone }}</a>
                    </div>
                    <div class="mb-3">
                        <strong>Adresse:</strong><br>
                        {{ $client->adresse }}
                    </div>
                    <div class="mb-3">
                        <strong>CIN:</strong><br>
                        <code>{{ $client->cin }}</code>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations détaillées -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations Personnelles</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nom:</strong> {{ $client->nom }}</p>
                            <p><strong>Prénom:</strong> {{ $client->prenom }}</p>
                            <p><strong>Date de naissance:</strong> {{ $client->formatted_date_naissance }}</p>
                            <p><strong>Âge:</strong> {{ $client->age }} ans</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Lieu de naissance:</strong> {{ $client->lieu_naissance }}</p>
                            <p><strong>Nationalité:</strong> {{ $client->nationalite }}</p>
                            <p><strong>Profession:</strong> {{ $client->profession ?? 'Non spécifié' }}</p>
                            <p><strong>Statut:</strong> 
                                <span class="badge badge-{{ $client->statut === 'actif' ? 'success' : ($client->statut === 'inactif' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($client->statut) }}
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    @if($client->notes)
                        <hr>
                        <h6 class="text-primary">Notes internes</h6>
                        <p>{{ $client->notes }}</p>
                    @endif
                </div>
            </div>

            <!-- Statistiques -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="h5 mb-0 font-weight-bold text-primary">{{ $client->contrats->count() }}</div>
                                    <div class="text-xs text-primary text-uppercase mb-1">Contrats</div>
                                    <div class="text-xs text-muted">{{ $client->nombre_contrats_actifs }} actifs</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="h5 mb-0 font-weight-bold text-success">{{ $client->sejours->count() }}</div>
                                    <div class="text-xs text-success text-uppercase mb-1">Séjours</div>
                                    <div class="text-xs text-muted">{{ $client->nombre_sejours_actifs }} actifs</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="h5 mb-0 font-weight-bold text-info">{{ $client->paiements->count() }}</div>
                                    <div class="text-xs text-info text-uppercase mb-1">Paiements</div>
                                    <div class="text-xs text-muted">{{ number_format($client->total_depenses, 0, ',', ' ') }} FCFA</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="h5 mb-0 font-weight-bold text-warning">{{ $client->recus->count() }}</div>
                                    <div class="text-xs text-warning text-uppercase mb-1">Reçus</div>
                                    <div class="text-xs text-muted">Émis</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contrats récents -->
            @if($client->contrats->count() > 0)
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Contrats Récents</h6>
                        <a href="{{ route('admin.contrats.index') }}?client={{ $client->id }}" class="btn btn-sm btn-outline-primary">
                            Voir tout
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Référence</th>
                                        <th>Type</th>
                                        <th>Statut</th>
                                        <th>Date Début</th>
                                        <th>Date Fin</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($client->contrats->take(5) as $contrat)
                                        <tr>
                                            <td><strong>{{ $contrat->reference }}</strong></td>
                                            <td>{{ ucfirst($contrat->type_contrat) }}</td>
                                            <td>
                                                <span class="badge badge-{{ $contrat->status === 'signe' ? 'success' : 'warning' }}">
                                                    {{ $contrat->status }}
                                                </span>
                                            </td>
                                            <td>{{ $contrat->date_debut->format('d/m/Y') }}</td>
                                            <td>{{ $contrat->date_fin->format('d/m/Y') }}</td>
                                            <td>
                                                <a href="{{ route('admin.contrats.show', $contrat) }}" class="btn btn-sm btn-outline-primary">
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
            @endif

            <!-- Séjours actifs -->
            @if($client->sejours_actifs > 0)
                <div class="card shadow">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Séjours Actifs</h6>
                        <a href="{{ route('admin.sejours.index') }}?client={{ $client->id }}" class="btn btn-sm btn-outline-primary">
                            Voir tout
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Logement</th>
                                        <th>Date Entrée</th>
                                        <th>Date Sortie</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($client->sejours->where('status', 'actif')->take(5) as $sejour)
                                        <tr>
                                            <td>{{ $sejour->logement->reference }}</td>
                                            <td>{{ $sejour->date_entree->format('d/m/Y') }}</td>
                                            <td>{{ $sejour->date_sortie_prevue->format('d/m/Y') }}</td>
                                            <td>
                                                <span class="badge badge-success">{{ $sejour->status }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.sejours.show', $sejour) }}" class="btn btn-sm btn-outline-primary">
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
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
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
                        window.location.href = '{{ route('admin.clients.index') }}';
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
