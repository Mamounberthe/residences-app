@extends('layouts.app')

@section('title', 'Recherche')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item active">Recherche</li>
@endsection

@section('page-title', 'Recherche Globale')
@section('page-subtitle', 'Recherchez dans tous les modules du système')

@section('content')
<div class="container-fluid">
    <!-- Barre de recherche -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.search') }}">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" class="form-control form-control-lg" 
                                   name="q" value="{{ $query }}" 
                                   placeholder="Rechercher des clients, contrats, séjours..." 
                                   autofocus>
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i> Rechercher
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control form-control-lg" name="type">
                            <option value="all" {{ $type == 'all' ? 'selected' : '' }}>Tous les modules</option>
                            <option value="clients" {{ $type == 'clients' ? 'selected' : '' }}>Clients</option>
                            <option value="contrats" {{ $type == 'contrats' ? 'selected' : '' }}>Contrats</option>
                            <option value="sejours" {{ $type == 'sejours' ? 'selected' : '' }}>Séjours</option>
                            <option value="paiements" {{ $type == 'paiements' ? 'selected' : '' }}>Paiements</option>
                            <option value="logements" {{ $type == 'logements' ? 'selected' : '' }}>Logements</option>
                            <option value="reservations" {{ $type == 'reservations' ? 'selected' : '' }}>Réservations</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="btn-group btn-group-lg w-100">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i> Rechercher
                            </button>
                            <a href="{{ route('admin.search') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Effacer
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Résultats -->
    @if($query)
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    Résultats de recherche pour "{{ $query }}"
                    <span class="badge badge-primary ml-2">{{ $results->count() }}</span>
                </h6>
                <div class="text-muted">
                    <small>Type: {{ ucfirst($type) }}</small>
                </div>
            </div>
            <div class="card-body">
                @if($results->count() > 0)
                    <div class="row">
                        @foreach($results as $result)
                            <div class="col-lg-6 col-xl-4 mb-3">
                                <div class="card border-left-{{ getBorderColor($result['type']) }} h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <span class="badge badge-{{ getBadgeColor($result['type']) }} badge-sm">
                                                    {{ ucfirst($result['type']) }}
                                                </span>
                                                <h6 class="mt-2 mb-1">
                                                    <a href="{{ $result['url'] }}" class="text-decoration-none">
                                                        {{ $result['title'] }}
                                                    </a>
                                                </h6>
                                                <p class="text-muted small mb-0">{{ $result['subtitle'] }}</p>
                                            </div>
                                            <div>
                                                <a href="{{ $result['url'] }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                        
                                        @if($result['type'] == 'client')
                                            <div class="row text-center small">
                                                <div class="col-4">
                                                    <strong>{{ $result['data']->contrats->count() }}</strong><br>
                                                    <span class="text-muted">Contrats</span>
                                                </div>
                                                <div class="col-4">
                                                    <strong>{{ $result['data']->sejours->count() }}</strong><br>
                                                    <span class="text-muted">Séjours</span>
                                                </div>
                                                <div class="col-4">
                                                    <strong>{{ $result['data']->statut }}</strong><br>
                                                    <span class="text-muted">Statut</span>
                                                </div>
                                            </div>
                                        @endif
                                        
                                        @if($result['type'] == 'contrat')
                                            <div class="row text-center small">
                                                <div class="col-6">
                                                    <strong>{{ $result['data']->date_debut->format('d/m/Y') }}</strong><br>
                                                    <span class="text-muted">Début</span>
                                                </div>
                                                <div class="col-6">
                                                    <strong>{{ $result['data']->date_fin->format('d/m/Y') }}</strong><br>
                                                    <span class="text-muted">Fin</span>
                                                </div>
                                            </div>
                                        @endif
                                        
                                        @if($result['type'] == 'paiement')
                                            <div class="row text-center small">
                                                <div class="col-6">
                                                    <strong>{{ number_format($result['data']->montant, 0, ',', ' ') }}</strong><br>
                                                    <span class="text-muted">Montant</span>
                                                </div>
                                                <div class="col-6">
                                                    <strong>{{ $result['data']->mode_paiement }}</strong><br>
                                                    <span class="text-muted">Mode</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination si nécessaire -->
                    @if($results->count() >= 50)
                        <div class="text-center mt-3">
                            <p class="text-muted">Affichage des 50 premiers résultats. Affinez votre recherche pour plus de précision.</p>
                        </div>
                    @endif
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucun résultat trouvé</h5>
                        <p class="text-muted">Essayez avec des termes différents ou vérifiez l'orthographe.</p>
                        <a href="{{ route('search') }}" class="btn btn-primary">
                            <i class="fas fa-redo"></i> Nouvelle recherche
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @else
        <!-- Recherche rapide -->
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-users fa-3x text-primary mb-3"></i>
                        <h5>Rechercher un Client</h5>
                        <p class="text-muted">Trouvez rapidement un client par nom, email ou téléphone</p>
                        <a href="{{ route('admin.search') }}?type=clients" class="btn btn-primary">
                            <i class="fas fa-search"></i> Clients
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-file-contract fa-3x text-success mb-3"></i>
                        <h5>Rechercher un Contrat</h5>
                        <p class="text-muted">Consultez les contrats par référence ou statut</p>
                        <a href="{{ route('admin.search') }}?type=contrats" class="btn btn-success">
                            <i class="fas fa-search"></i> Contrats
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-bed fa-3x text-info mb-3"></i>
                        <h5>Rechercher un Séjour</h5>
                        <p class="text-muted">Trouvez les séjours en cours ou passés</p>
                        <a href="{{ route('admin.search') }}?type=sejours" class="btn btn-info">
                            <i class="fas fa-search"></i> Séjours
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-money-bill-wave fa-3x text-warning mb-3"></i>
                        <h5>Rechercher un Paiement</h5>
                        <p class="text-muted">Consultez les paiements par montant ou mode</p>
                        <a href="{{ route('admin.search') }}?type=paiements" class="btn btn-warning">
                            <i class="fas fa-search"></i> Paiements
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-home fa-3x text-secondary mb-3"></i>
                        <h5>Rechercher un Logement</h5>
                        <p class="text-muted">Trouvez des logements par référence ou type</p>
                        <a href="{{ route('admin.search') }}?type=logements" class="btn btn-secondary">
                            <i class="fas fa-search"></i> Logements
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-calendar-check fa-3x text-danger mb-3"></i>
                        <h5>Rechercher une Réservation</h5>
                        <p class="text-muted">Consultez les réservations par statut</p>
                        <a href="{{ route('admin.search') }}?type=reservations" class="btn btn-danger">
                            <i class="fas fa-search"></i> Réservations
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
// Fonctions utilitaires pour les couleurs
function getBorderColor(type) {
    const colors = {
        'client': 'primary',
        'contrat': 'success',
        'sejour': 'info',
        'paiement': 'warning',
        'logement': 'secondary',
        'reservation': 'danger'
    };
    return colors[type] || 'primary';
}

function getBadgeColor(type) {
    const colors = {
        'client': 'primary',
        'contrat': 'success',
        'sejour': 'info',
        'paiement': 'warning',
        'logement': 'secondary',
        'reservation': 'danger'
    };
    return colors[type] || 'primary';
}

// Auto-focus sur le champ de recherche
$(document).ready(function() {
    $('input[name="q"]').focus();
});
</script>
@endpush
