@extends('layouts.app')

@section('title', 'Paiements - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('manager.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Paiements</li>
@endsection

@section('page-title', 'Gestion des Paiements')

@section('page-actions')
<a href="{{ route('manager.paiements.create') }}" class="btn btn-primary-custom">
    <i class="fas fa-plus me-1"></i> Nouveau paiement
</a>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card shadow table-custom">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-money-bill-wave me-2"></i> Liste des paiements
            </h6>
        </div>
        <div class="card-body">
            <!-- Résumé des paiements -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-left-success">
                        <div class="card-body">
                            <h6 class="text-success">Total du jour</h6>
                            <h3>{{ number_format($paiements->where('date_paiement', today())->sum('montant'), 0, ',', ' ') }} FCFA</h3>
                            <small>{{ $paiements->where('date_paiement', today())->count() }} paiement(s)</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-primary">
                        <div class="card-body">
                            <h6 class="text-primary">Total du mois</h6>
                            <h3>{{ number_format($paiements->whereBetween('date_paiement', [now()->startOfMonth(), now()->endOfMonth()])->sum('montant'), 0, ',', ' ') }} FCFA</h3>
                            <small>{{ $paiements->whereBetween('date_paiement', [now()->startOfMonth(), now()->endOfMonth()])->count() }} paiement(s)</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-info">
                        <div class="card-body">
                            <h6 class="text-info">Espèces</h6>
                            <h3>{{ number_format($paiements->where('mode_paiement', 'especes')->sum('montant'), 0, ',', ' ') }} FCFA</h3>
                            <small>{{ $paiements->where('mode_paiement', 'especes')->count() }} paiement(s)</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-warning">
                        <div class="card-body">
                            <h6 class="text-warning">Virements</h6>
                            <h3>{{ number_format($paiements->where('mode_paiement', 'virement')->sum('montant'), 0, ',', ' ') }} FCFA</h3>
                            <small>{{ $paiements->where('mode_paiement', 'virement')->count() }} paiement(s)</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover" id="paiementsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Séjour</th>
                            <th>Montant</th>
                            <th>Mode</th>
                            <th>Référence</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paiements as $paiement)
                        <tr>
                            <td>
                                <div>
                                    <strong>{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}</strong>
                                    <br>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('H:i') }}</small>
                                </div>
                            </td>
                            <td>
                                @if($paiement->sejour && $paiement->sejour->client)
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle-sm bg-primary text-white me-2">
                                            {{ substr($paiement->sejour->client->firstname, 0, 1) }}{{ substr($paiement->sejour->client->lastname, 0, 1) }}
                                        </div>
                                        <div>
                                            <strong>{{ $paiement->sejour->client->firstname }} {{ $paiement->sejour->client->lastname }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $paiement->sejour->client->phone }}</small>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted">Client inconnu</span>
                                @endif
                            </td>
                            <td>
                                @if($paiement->sejour)
                                    <div>
                                        <strong>Séjour #{{ $paiement->sejour_id }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $paiement->sejour->logement->reference ?? 'N/A' }}
                                            @if($paiement->sejour->logement && $paiement->sejour->logement->residence)
                                                • {{ $paiement->sejour->logement->residence->name }}
                                            @endif
                                        </small>
                                    </div>
                                @else
                                    <span class="text-danger">Séjour supprimé</span>
                                @endif
                            </td>
                            <td>
                                <div class="text-center">
                                    <h5 class="mb-0 text-success">
                                        {{ number_format($paiement->montant, 0, ',', ' ') }} FCFA
                                    </h5>
                                </div>
                            </td>
                            <td>
                                @php
                                    $badgeClass = [
                                        'especes' => 'bg-success',
                                        'virement' => 'bg-primary',
                                        'cheque' => 'bg-warning',
                                        'carte' => 'bg-info'
                                    ][$paiement->mode_paiement] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $badgeClass }}">
                                    {{ ucfirst($paiement->mode_paiement) }}
                                </span>
                            </td>
                            <td>
                                @if($paiement->reference)
                                    <code>{{ $paiement->reference }}</code>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('manager.paiements.show', $paiement) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($paiement->sejour)
                                        <a href="{{ route('manager.sejours.show', $paiement->sejour) }}" class="btn btn-sm btn-outline-info"
                                           title="Voir le séjour">
                                            <i class="fas fa-calendar-check"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-money-bill-wave-slash fa-2x text-muted mb-3"></i>
                                <p class="text-muted">Aucun paiement enregistré</p>
                                <a href="{{ route('manager.paiements.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i> Enregistrer un paiement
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
                                <i class="fas fa-filter me-2"></i>Filtrer les paiements
                            </h6>
                            <form method="GET" action="{{ route('manager.paiements.index') }}" class="row g-2">
                                <div class="col-md-3">
                                    <label class="form-label">Date début</label>
                                    <input type="date" class="form-control form-control-sm" name="date_debut"
                                           value="{{ request('date_debut') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Date fin</label>
                                    <input type="date" class="form-control form-control-sm" name="date_fin"
                                           value="{{ request('date_fin') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Mode de paiement</label>
                                    <select class="form-select form-select-sm" name="mode_paiement">
                                        <option value="">Tous</option>
                                        <option value="especes" {{ request('mode_paiement') == 'especes' ? 'selected' : '' }}>Espèces</option>
                                        <option value="virement" {{ request('mode_paiement') == 'virement' ? 'selected' : '' }}>Virement</option>
                                        <option value="cheque" {{ request('mode_paiement') == 'cheque' ? 'selected' : '' }}>Chèque</option>
                                        <option value="carte" {{ request('mode_paiement') == 'carte' ? 'selected' : '' }}>Carte</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Client</label>
                                    <input type="text" class="form-control form-control-sm" name="client"
                                           value="{{ request('client') }}" placeholder="Nom client...">
                                </div>
                                <div class="col-md-12 mt-3">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-search me-1"></i> Filtrer
                                    </button>
                                    <a href="{{ route('manager.paiements.index') }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-redo me-1"></i> Réinitialiser
                                    </a>
                                    @if(request()->hasAny(['date_debut', 'date_fin', 'mode_paiement', 'client']))
                                        <span class="ms-2 text-muted">
                                            <i class="fas fa-filter me-1"></i>
                                            Filtres actifs
                                        </span>
                                    @endif
                                </div>
                            </form>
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
        // Si des filtres sont présents, afficher un message
        const urlParams = new URLSearchParams(window.location.search);
        const hasFilters = Array.from(urlParams.keys()).some(key =>
            ['date_debut', 'date_fin', 'mode_paiement', 'client'].includes(key)
        );

        if (hasFilters) {
            // Ajouter un badge de notification
            const cardHeader = document.querySelector('.card-header');
            const filterBadge = document.createElement('span');
            filterBadge.className = 'badge bg-warning float-end';
            filterBadge.textContent = 'Filtré';
            filterBadge.style.marginTop = '5px';
            cardHeader.appendChild(filterBadge);
        }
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
