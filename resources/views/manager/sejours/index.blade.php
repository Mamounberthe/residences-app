
@extends('layouts.app')

@section('title', 'Séjours - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('manager.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Séjours</li>
@endsection

@section('page-title', 'Gestion des Séjours')

@section('page-actions')
<a href="{{ route('manager.sejours.create') }}" class="btn btn-primary-custom">
    <i class="fas fa-plus me-1"></i> Nouveau séjour
</a>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card shadow table-custom">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-calendar-check me-2"></i> Liste des séjours
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="sejoursTable">
                    <thead class="table-light">
                        <tr>
                            <th>Client</th>
                            <th>Logement</th>
                            <th>Dates</th>
                            <th>Statut</th>
                            <th>Paiements</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sejours as $sejour)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle-sm bg-primary text-white me-2">
                                        {{ substr($sejour->client->firstname, 0, 1) }}{{ substr($sejour->client->lastname, 0, 1) }}
                                    </div>
                                    <div>
                                        <strong>{{ $sejour->client->firstname }} {{ $sejour->client->lastname }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $sejour->client->phone }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $sejour->logement->reference }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $sejour->logement->type }}</small>
                                    <br>
                                    <small><i class="fas fa-hotel me-1"></i>{{ $sejour->logement->residence->name }}</small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <small class="d-block">
                                        <i class="fas fa-sign-in-alt text-success me-1"></i>
                                        {{ \Carbon\Carbon::parse($sejour->date_entree)->format('d/m/Y') }}
                                    </small>
                                    <small class="d-block">
                                        <i class="fas fa-sign-out-alt text-warning me-1"></i>
                                        {{ \Carbon\Carbon::parse($sejour->date_sortie_prevue)->format('d/m/Y') }}
                                    </small>
                                    @if($sejour->date_sortie_effective)
                                    <small class="d-block text-danger">
                                        <i class="fas fa-door-closed me-1"></i>
                                        Sortie: {{ \Carbon\Carbon::parse($sejour->date_sortie_effective)->format('d/m/Y') }}
                                    </small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($sejour->status === 'actif')
                                    <span class="badge bg-success">Actif</span>
                                    @php
                                        $joursRestants = \Carbon\Carbon::parse($sejour->date_sortie_prevue)->diffInDays(now());
                                    @endphp
                                    @if($joursRestants <= 2)
                                        <br><small class="text-danger"><i class="fas fa-clock"></i> {{ $joursRestants }}j restant(s)</small>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">Clos</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $totalPaiements = $sejour->paiements->sum('montant');
                                @endphp
                                <div class="text-center">
                                    <div class="h6 mb-0 {{ $totalPaiements > 0 ? 'text-success' : 'text-danger' }}">
                                        {{ number_format($totalPaiements, 0, ',', ' ') }} FCFA
                                    </div>
                                    <small class="text-muted">{{ $sejour->paiements->count() }} paiement(s)</small>
                                </div>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('manager.sejours.show', $sejour) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($sejour->status === 'actif')
                                        <form action="{{ route('manager.sejours.cloturer', $sejour) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success"
                                                    onclick="return confirm('Clôturer ce séjour ?')"
                                                    title="Clôturer">
                                                <i class="fas fa-door-closed"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('manager.paiements.create') }}?sejour_id={{ $sejour->id }}"
                                           class="btn btn-sm btn-outline-warning"
                                           title="Ajouter paiement">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-calendar-times fa-2x text-muted mb-3"></i>
                                <p class="text-muted">Aucun séjour enregistré</p>
                                <a href="{{ route('manager.sejours.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i> Créer un séjour
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Filtres -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card border-primary">
                        <div class="card-body">
                            <h6 class="card-title text-primary mb-3">
                                <i class="fas fa-filter me-2"></i>Filtrer les séjours
                            </h6>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Statut</label>
                                    <select class="form-select form-select-sm" id="filterStatus">
                                        <option value="">Tous les statuts</option>
                                        <option value="actif">Actifs</option>
                                        <option value="clos">Clos</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Date début</label>
                                    <input type="date" class="form-control form-control-sm" id="filterStartDate">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Date fin</label>
                                    <input type="date" class="form-control form-control-sm" id="filterEndDate">
                                </div>
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-primary" id="applyFilter">
                                    <i class="fas fa-search me-1"></i> Appliquer
                                </button>
                                <button class="btn btn-sm btn-outline-secondary" id="resetFilter">
                                    <i class="fas fa-redo me-1"></i> Réinitialiser
                                </button>
                            </div>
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
    document.addEventListener('DOMContentLoaded', function() {
        const table = document.getElementById('sejoursTable');
        const filterStatus = document.getElementById('filterStatus');
        const filterStartDate = document.getElementById('filterStartDate');
        const filterEndDate = document.getElementById('filterEndDate');
        const applyFilter = document.getElementById('applyFilter');
        const resetFilter = document.getElementById('resetFilter');

        // Appliquer le filtre
        applyFilter.addEventListener('click', function() {
            let url = new URL(window.location.href);
            url.searchParams.set('status', filterStatus.value);
            if (filterStartDate.value) url.searchParams.set('date_start', filterStartDate.value);
            if (filterEndDate.value) url.searchParams.set('date_end', filterEndDate.value);

            window.location.href = url.toString();
        });

        // Réinitialiser les filtres
        resetFilter.addEventListener('click', function() {
            filterStatus.value = '';
            filterStartDate.value = '';
            filterEndDate.value = '';
            window.location.href = '{{ route("manager.sejours.index") }}';
        });

        // Pré-remplir les filtres depuis l'URL
        const urlParams = new URLSearchParams(window.location.search);
        filterStatus.value = urlParams.get('status') || '';
        filterStartDate.value = urlParams.get('date_start') || '';
        filterEndDate.value = urlParams.get('date_end') || '';
    });
</script>
@endpush

@push('styles')
<style>
    .avatar-circle-sm {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 12px;
    }
</style>
@endpush
