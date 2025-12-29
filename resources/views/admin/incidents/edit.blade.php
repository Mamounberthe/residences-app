@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Éditer l'incident</h1>
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <form action="{{ route('admin.incidents.update', $incident) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="logement_id" class="form-label">Logement *</label>
            <select name="logement_id" id="logement_id" class="form-select" required>
                <option value="">Sélectionner un logement</option>
                @foreach($logements as $logement)
                    <option value="{{ $logement->id }}" {{ old('logement_id', $incident->logement_id) == $logement->id ? 'selected' : '' }}>
                        {{ $logement->reference }} - {{ $logement->residence->name }}
                    </option>
                @endforeach
            </select>
            @error('logement_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="sejour_id" class="form-label">Séjour (optionnel)</label>
            <select name="sejour_id" id="sejour_id" class="form-select">
                <option value="">Aucun séjour associé</option>
                @foreach($sejours as $sejour)
                    <option value="{{ $sejour->id }}" {{ old('sejour_id', $incident->sejour_id) == $sejour->id ? 'selected' : '' }}>
                        Séjour #{{ $sejour->id }} - {{ $sejour->client->firstname }} {{ $sejour->client->lastname }} 
                        ({{ $sejour->logement->reference }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="titre" class="form-label">Titre *</label>
            <input type="text" name="titre" id="titre" class="form-control" required value="{{ old('titre', $incident->titre) }}">
            @error('titre')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description *</label>
            <textarea name="description" id="description" class="form-control" rows="5" required>{{ old('description', $incident->description) }}</textarea>
            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Statut *</label>
            <select name="status" id="status" class="form-select" required>
                <option value="ouvert" {{ old('status', $incident->status) == 'ouvert' ? 'selected' : '' }}>Ouvert</option>
                <option value="en_cours" {{ old('status', $incident->status) == 'en_cours' ? 'selected' : '' }}>En cours</option>
                <option value="resolu" {{ old('status', $incident->status) == 'resolu' ? 'selected' : '' }}>Résolu</option>
            </select>
            @error('status')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('admin.incidents.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
