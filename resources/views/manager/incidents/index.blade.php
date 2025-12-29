@extends('layouts.app')

@section('title', 'Incidents - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('manager.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Incidents</li>
@endsection

@section('page-title', 'Gestion des Incidents')

@section('page-actions')
<a href="{{ route('manager.incidents.create') }}" class="btn btn-primary-custom">
    <i class="fas fa-plus me-1"></i> Nouvel incident
</a>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card shadow table-custom">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-exclamation-triangle me-2"></i> Liste des incidents
            </h6>
        </div>
        <div class="card-body">
            <!-- Résumé des incidents -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-left-danger">
                        <div class="card-body">
                            <h6 class="text-danger">À traiter</h6>
                            <h3>{{ $incidents->where('status', 'ouvert')->count() }}</h3>
                            <small>Incidents ouverts</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-warning">
                        <div class="card-body">
                            <h6 class="text-warning">En cours</h6>
                            <h3>{{ $incidents->where('status', 'en_cours')->count() }}</h3>
                            <small>En traitement</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-success">
                        <div class="card-body">
                            <h6 class="text-success">Résolus</h6>
                            <h3>{{ $incidents->where('status', 'resolu')->count() }}</h3>
                            <small>Ce mois</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-info">
                        <div class="card-body">
                            <h6 class="text-info">Moyenne</h6>
                            <h3>{{ number_format($incidents->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count() / now()->day, 1) }}/jour</h3>
                            <small>Taux ce mois</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtres rapides -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card border-primary">
                        <div class="card-body">
                            <h6 class="card-title text-primary mb-3">
                                <i class="fas fa-filter me-2"></i>Filtres rapides
                            </h6>
                            <div class="row g-2">
                                <div class="col-md-3">
                                    <a href="{{ route('manager.incidents.index') }}"
                                       class="btn btn-sm w-100 {{ !request('status') ? 'btn-danger' : 'btn-outline-danger' }}">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        Tous ({{ $incidents->count() }})
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('manager.incidents.index', ['status' => 'ouvert']) }}"
                                       class="btn btn-sm w-100 {{ request('status') == 'ouvert' ? 'btn-danger' : 'btn-outline-danger' }}">
                                        <i class="fas fa-clock me-1"></i>
                                        Ouverts ({{ $incidents->where('status', 'ouvert')->count() }})
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('manager.incidents.index', ['status' => 'en_cours']) }}"
                                       class="btn btn-sm w-100 {{ request('status') == 'en_cours' ? 'btn-warning' : 'btn-outline-warning' }}">
                                        <i class="fas fa-tools me-1"></i>
                                        En cours ({{ $incidents->where('status', 'en_cours')->count() }})
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('manager.incidents.index', ['status' => 'resolu']) }}"
                                       class="btn btn-sm w-100 {{ request('status') == 'resolu' ? 'btn-success' : 'btn-outline-success' }}">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Résolus ({{ $incidents->where('status', 'resolu')->count() }})
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover" id="incidentsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Titre</th>
                            <th>Logement</th>
                            <th>Séjour</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($incidents as $incident)
                        <tr>
                            <td>
                                <div>
                                    <strong>{{ \Carbon\Carbon::parse($incident->created_at)->format('d/m/Y') }}</strong>
                                    <br>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($incident->created_at)->format('H:i') }}</small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ Str::limit($incident->titre, 40) }}</strong>
                                    <br>
                                    <small class="text-muted">{{ Str::limit($incident->description, 50) }}</small>
                                </div>
                            </td>
                            <td>
                                @if($incident->logement)
                                    <div>
                                        <span class="badge bg-secondary">{{ $incident->logement->reference }}</span>
                                        <br>
                                        <small>{{ $incident->logement->residence->name }}</small>
                                    </div>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($incident->sejour)
                                    <div>
                                        <strong>Séjour #{{ $incident->sejour_id }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $incident->sejour->client->firstname }} {{ $incident->sejour->client->lastname }}
                                        </small>
                                    </div>
                                @else
                                    <span class="text-muted">Aucun séjour</span>
                                @endif
                            </td>
                            <td>
                                @if($incident->status === 'ouvert')
                                    <span class="badge bg-danger">Ouvert</span>
                                    @php
                                        $hoursOpen = \Carbon\Carbon::parse($incident->created_at)->diffInHours(now());
                                    @endphp
                                    @if($hoursOpen > 24)
                                        <br><small class="text-danger">{{ $hoursOpen }}h</small>
                                    @endif
                                @elseif($incident->status === 'en_cours')
                                    <span class="badge bg-warning">En cours</span>
                                @else
                                    <span class="badge bg-success">Résolu</span>
                                    @if($incident->date_resolution)
                                        <br><small class="text-muted">{{ \Carbon\Carbon::parse($incident->date_resolution)->format('d/m') }}</small>
                                    @endif
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('manager.incidents.show', $incident) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($incident->status !== 'resolu')
                                        <a href="{{ route('manager.incidents.edit', $incident) }}" class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-success"
                                                data-bs-toggle="modal" data-bs-target="#resolveModal{{ $incident->id }}">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @endif
                                    @if($incident->sejour)
                                        <a href="{{ route('manager.sejours.show', $incident->sejour) }}" class="btn btn-sm btn-outline-info"
                                           title="Voir le séjour">
                                            <i class="fas fa-calendar-check"></i>
                                        </a>
                                    @endif
                                </div>

                                <!-- Modal de résolution -->
                                <div class="modal fade" id="resolveModal{{ $incident->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Marquer comme résolu</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('manager.incidents.resoudre', $incident) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="resolution{{ $incident->id }}" class="form-label">
                                                            Description de la résolution
                                                        </label>
                                                        <textarea class="form-control" id="resolution{{ $incident->id }}"
                                                                  name="resolution" rows="4" required
                                                                  placeholder="Décrivez comment l'incident a été résolu..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-success">Marquer comme résolu</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                                <p class="text-success">Aucun incident enregistré</p>
                                <a href="{{ route('manager.incidents.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i> Déclarer un incident
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Statistiques avancées -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-chart-bar me-2"></i>
                                Incidents par logement (30 derniers jours)
                            </h6>
                        </div>
                        <div class="card-body">
                            @php
                                $thirtyDaysAgo = now()->subDays(30);
                                $incidentsByLogement = $incidents->where('created_at', '>=', $thirtyDaysAgo)
                                    ->groupBy('logement_id')
                                    ->map(function($items, $logementId) {
                                        $logement = \App\Models\Logement::find($logementId);
                                        return [
                                            'count' => $items->count(),
                                            'logement' => $logement,
                                            'open' => $items->where('status', 'ouvert')->count(),
                                            'in_progress' => $items->where('status', 'en_cours')->count(),
                                        ];
                                    })
                                    ->sortByDesc('count')
                                    ->take(5);
                            @endphp

                            @if($incidentsByLogement->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($incidentsByLogement as $logementId => $data)
                                        @if($data['logement'])
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>{{ $data['logement']->reference }}</strong>
                                                        <small class="text-muted d-block">{{ $data['logement']->residence->name }}</small>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="badge bg-danger">{{ $data['open'] }} ouvert(s)</span>
                                                        <span class="badge bg-warning">{{ $data['in_progress'] }} en cours</span>
                                                        <div class="mt-1">
                                                            <small class="text-muted">Total: {{ $data['count'] }} incident(s)</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <p class="text-center text-muted">Aucun incident ces 30 derniers jours</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-history me-2"></i>
                                Dernières résolutions
                            </h6>
                        </div>
                        <div class="card-body">
                            @php
                                $recentResolved = $incidents->where('status', 'resolu')
                                    ->sortByDesc('date_resolution')
                                    ->take(5);
                            @endphp

                            @if($recentResolved->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($recentResolved as $incident)
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>{{ Str::limit($incident->titre, 30) }}</strong>
                                                    @if($incident->logement)
                                                        <small class="text-muted d-block">
                                                            {{ $incident->logement->reference }}
                                                        </small>
                                                    @endif
                                                </div>
                                                <div class="text-end">
                                                    @if($incident->date_resolution)
                                                        <small class="text-muted">
                                                            {{ \Carbon\Carbon::parse($incident->date_resolution)->format('d/m H:i') }}
                                                        </small>
                                                    @endif
                                                    <div class="mt-1">
                                                        <a href="{{ route('manager.incidents.show', $incident) }}"
                                                           class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            @if($incident->resolution)
                                                <small class="text-muted mt-1 d-block">
                                                    <i class="fas fa-check-circle me-1"></i>
                                                    {{ Str::limit($incident->resolution, 60) }}
                                                </small>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-center text-muted">Aucune résolution récente</p>
                            @endif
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
        // Si un filtre de statut est actif, ajouter un badge
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');

        if (status) {
            const cardHeader = document.querySelector('.card-header');
            const statusBadge = document.createElement('span');
            statusBadge.className = 'badge bg-warning float-end';

            const statusLabels = {
                'ouvert': 'Ouverts',
                'en_cours': 'En cours',
                'resolu': 'Résolus'
            };

            statusBadge.textContent = 'Filtré: ' + (statusLabels[status] || status);
            statusBadge.style.marginTop = '5px';
            cardHeader.appendChild(statusBadge);
        }
    });
</script>
@endpush
