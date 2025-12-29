
@extends('layouts.app')

@section('title', 'Dépenses - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('manager.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Dépenses</li>
@endsection

@section('page-title', 'Gestion des Dépenses')

@section('page-actions')
<a href="{{ route('manager.depenses.create') }}" class="btn btn-primary-custom">
    <i class="fas fa-plus me-1"></i> Nouvelle dépense
</a>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card shadow table-custom">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-chart-line me-2"></i> Liste des dépenses
            </h6>
        </div>
        <div class="card-body">
            <!-- Résumé des dépenses -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-left-danger">
                        <div class="card-body">
                            <h6 class="text-danger">Total du jour</h6>
                            <h3>{{ number_format($depenses->where('date_depense', today())->sum('montant'), 0, ',', ' ') }} FCFA</h3>
                            <small>{{ $depenses->where('date_depense', today())->count() }} dépense(s)</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-warning">
                        <div class="card-body">
                            <h6 class="text-warning">Total du mois</h6>
                            <h3>{{ number_format($depenses->whereBetween('date_depense', [now()->startOfMonth(), now()->endOfMonth()])->sum('montant'), 0, ',', ' ') }} FCFA</h3>
                            <small>{{ $depenses->whereBetween('date_depense', [now()->startOfMonth(), now()->endOfMonth()])->count() }} dépense(s)</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-info">
                        <div class="card-body">
                            <h6 class="text-info">Par catégorie</h6>
                            <div class="small">
                                @php
                                    $categories = $depenses->groupBy('categorie')->map(function($items) {
                                        return $items->sum('montant');
                                    })->sortDesc()->take(3);
                                @endphp
                                @foreach($categories as $categorie => $total)
                                    <div>{{ ucfirst($categorie) }}: {{ number_format($total, 0, ',', ' ') }} FCFA</div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-success">
                        <div class="card-body">
                            <h6 class="text-success">Moyenne/jour</h6>
                            @php
                                $avgDay = $depenses->whereBetween('date_depense', [now()->startOfMonth(), now()->endOfMonth()])
                                    ->sum('montant') / now()->day;
                            @endphp
                            <h3>{{ number_format($avgDay, 0, ',', ' ') }} FCFA</h3>
                            <small>Ce mois</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover" id="depensesTable">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Catégorie</th>
                            <th>Description</th>
                            <th>Lieu</th>
                            <th>Montant</th>
                            <th>Fournisseur</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($depenses as $depense)
                        <tr>
                            <td>
                                <div>
                                    <strong>{{ \Carbon\Carbon::parse($depense->date_depense)->format('d/m/Y') }}</strong>
                                </div>
                            </td>
                            <td>
                                @php
                                    $badgeClass = [
                                        'maintenance' => 'bg-warning',
                                        'nettoyage' => 'bg-info',
                                        'reparation' => 'bg-danger',
                                        'fournitures' => 'bg-primary',
                                        'autres' => 'bg-secondary'
                                    ][$depense->categorie] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $badgeClass }}">
                                    {{ ucfirst($depense->categorie) }}
                                </span>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ Str::limit($depense->description, 50) }}</strong>
                                    @if($depense->facture_reference)
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-file-invoice me-1"></i>
                                            {{ $depense->facture_reference }}
                                        </small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($depense->logement)
                                    <div>
                                        <span class="badge bg-secondary">{{ $depense->logement->reference }}</span>
                                        <br>
                                        <small>{{ $depense->logement->residence->name }}</small>
                                    </div>
                                @elseif($depense->residence)
                                    <div>
                                        <i class="fas fa-hotel me-1"></i>
                                        {{ $depense->residence->name }}
                                    </div>
                                @else
                                    <span class="text-muted">Général</span>
                                @endif
                            </td>
                            <td>
                                <div class="text-center">
                                    <h5 class="mb-0 text-danger">
                                        {{ number_format($depense->montant, 0, ',', ' ') }} FCFA
                                    </h5>
                                </div>
                            </td>
                            <td>
                                @if($depense->fournisseur)
                                    <span class="badge bg-light text-dark">{{ $depense->fournisseur }}</span>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('manager.depenses.show', $depense) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($depense->logement)
                                        <a href="{{ route('admin.logements.show', $depense->logement) }}" class="btn btn-sm btn-outline-info"
                                           title="Voir le logement">
                                            <i class="fas fa-home"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-receipt fa-2x text-muted mb-3"></i>
                                <p class="text-muted">Aucune dépense enregistrée</p>
                                <a href="{{ route('manager.depenses.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i> Enregistrer une dépense
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Statistiques par catégorie -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-chart-pie me-2"></i>
                                Dépenses par catégorie ({{ now()->format('F') }})
                            </h6>
                        </div>
                        <div class="card-body">
                            @php
                                $depensesMois = $depenses->whereBetween('date_depense', [now()->startOfMonth(), now()->endOfMonth()]);
                                $categories = $depensesMois->groupBy('categorie');
                            @endphp

                            @if($categories->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($categories as $categorie => $items)
                                        @php
                                            $total = $items->sum('montant');
                                            $percentage = $depensesMois->sum('montant') > 0 ? ($total / $depensesMois->sum('montant')) * 100 : 0;
                                        @endphp
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="badge {{ [
                                                    'maintenance' => 'bg-warning',
                                                    'nettoyage' => 'bg-info',
                                                    'reparation' => 'bg-danger',
                                                    'fournitures' => 'bg-primary',
                                                    'autres' => 'bg-secondary'
                                                ][$categorie] ?? 'bg-secondary' }}">
                                                    {{ ucfirst($categorie) }}
                                                </span>
                                                <small class="ms-2">{{ $items->count() }} dépense(s)</small>
                                            </div>
                                            <div class="text-end">
                                                <strong>{{ number_format($total, 0, ',', ' ') }} FCFA</strong>
                                                <div class="progress mt-1" style="height: 5px; width: 100px;">
                                                    <div class="progress-bar {{ [
                                                        'maintenance' => 'bg-warning',
                                                        'nettoyage' => 'bg-info',
                                                        'reparation' => 'bg-danger',
                                                        'fournitures' => 'bg-primary',
                                                        'autres' => 'bg-secondary'
                                                    ][$categorie] ?? 'bg-secondary' }}"
                                                    role="progressbar" style="width: {{ $percentage }}%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-center text-muted">Aucune dépense ce mois-ci</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-filter me-2"></i>
                                Filtres rapides
                            </h6>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('manager.depenses.index') }}" class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label">Période</label>
                                    <select class="form-select form-select-sm" name="periode">
                                        <option value="">Toutes les périodes</option>
                                        <option value="today" {{ request('periode') == 'today' ? 'selected' : '' }}>Aujourd'hui</option>
                                        <option value="week" {{ request('periode') == 'week' ? 'selected' : '' }}>Cette semaine</option>
                                        <option value="month" {{ request('periode') == 'month' ? 'selected' : '' }}>Ce mois</option>
                                        <option value="last_month" {{ request('periode') == 'last_month' ? 'selected' : '' }}>Mois dernier</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Catégorie</label>
                                    <select class="form-select form-select-sm" name="categorie">
                                        <option value="">Toutes catégories</option>
                                        <option value="maintenance" {{ request('categorie') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                        <option value="nettoyage" {{ request('categorie') == 'nettoyage' ? 'selected' : '' }}>Nettoyage</option>
                                        <option value="reparation" {{ request('categorie') == 'reparation' ? 'selected' : '' }}>Réparation</option>
                                        <option value="fournitures" {{ request('categorie') == 'fournitures' ? 'selected' : '' }}>Fournitures</option>
                                        <option value="autres" {{ request('categorie') == 'autres' ? 'selected' : '' }}>Autres</option>
                                    </select>
                                </div>
                                <div class="col-md-12 mt-3">
                                    <button type="submit" class="btn btn-sm btn-outline-primary w-100">
                                        <i class="fas fa-search me-1"></i> Appliquer les filtres
                                    </button>
                                    @if(request()->hasAny(['periode', 'categorie']))
                                        <a href="{{ route('manager.depenses.index') }}" class="btn btn-sm btn-outline-secondary w-100 mt-2">
                                            <i class="fas fa-redo me-1"></i> Réinitialiser
                                        </a>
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
        // Afficher un badge si des filtres sont actifs
        const urlParams = new URLSearchParams(window.location.search);
        const hasFilters = Array.from(urlParams.keys()).some(key =>
            ['periode', 'categorie'].includes(key)
        );

        if (hasFilters) {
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

