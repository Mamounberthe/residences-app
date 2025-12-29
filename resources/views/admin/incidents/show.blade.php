@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détail de l'incident #{{ $incident->id }}</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    <div class="card mb-3">
        <div class="card-body">
            <h4>{{ $incident->titre }}</h4>
            <hr>
            <p><b>Statut:</b> 
                @if($incident->status === 'ouvert')
                    <span class="badge bg-danger">Ouvert</span>
                @elseif($incident->status === 'en_cours')
                    <span class="badge bg-warning">En cours</span>
                @else
                    <span class="badge bg-success">Résolu</span>
                @endif
            </p>
            <p><b>Date de déclaration:</b> {{ $incident->created_at->format('d/m/Y H:i') }}</p>
            @if($incident->date_resolution)
                <p><b>Date de résolution:</b> {{ \Carbon\Carbon::parse($incident->date_resolution)->format('d/m/Y') }}</p>
            @endif
            <p><b>Déclaré par:</b> {{ $incident->user->name ?? '-' }}</p>
        </div>
    </div>
    
    <div class="card mb-3">
        <div class="card-body">
            <h4>Description</h4>
            <p>{{ $incident->description }}</p>
        </div>
    </div>
    
    <div class="card mb-3">
        <div class="card-body">
            <h4>Informations</h4>
            <hr>
            <p><b>Logement:</b> {{ $incident->logement->reference }} - {{ $incident->logement->residence->name }}</p>
            @if($incident->sejour)
                <p><b>Séjour associé:</b> Séjour #{{ $incident->sejour->id }} - {{ $incident->sejour->client->firstname }} {{ $incident->sejour->client->lastname }}</p>
            @endif
        </div>
    </div>
    
    @if($incident->resolution)
    <div class="card mb-3">
        <div class="card-body">
            <h4>Résolution</h4>
            <p>{{ $incident->resolution }}</p>
        </div>
    </div>
    @endif
    
    <div class="mt-3">
        @if($incident->status !== 'resolu')
            <a href="{{ route('admin.incidents.edit', $incident) }}" class="btn btn-warning">Éditer</a>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#resoudreModal">Marquer comme résolu</button>
        @endif
        <a href="{{ route('admin.incidents.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>
</div>

<!-- Modal pour résoudre -->
@if($incident->status !== 'resolu')
<div class="modal fade" id="resoudreModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.incidents.resoudre', $incident) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Résoudre l'incident</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="resolution" class="form-label">Description de la résolution *</label>
                        <textarea name="resolution" id="resolution" class="form-control" rows="4" required></textarea>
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
@endif
@endsection
