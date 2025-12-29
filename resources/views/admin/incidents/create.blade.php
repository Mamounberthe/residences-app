@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Déclarer un incident</h1>
    <form action="{{ route('admin.incidents.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="logement_id" class="form-label">Logement *</label>
            <select name="logement_id" id="logement_id" class="form-select" required>
                <option value="">Sélectionner un logement</option>
                @foreach($logements as $logement)
                    <option value="{{ $logement->id }}" {{ old('logement_id') == $logement->id ? 'selected' : '' }}>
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
                    <option value="{{ $sejour->id }}" {{ old('sejour_id') == $sejour->id ? 'selected' : '' }}>
                        Séjour #{{ $sejour->id }} - {{ $sejour->client->firstname }} {{ $sejour->client->lastname }} 
                        ({{ $sejour->logement->reference }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="titre" class="form-label">Titre *</label>
            <input type="text" name="titre" id="titre" class="form-control" required value="{{ old('titre') }}">
            @error('titre')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description *</label>
            <textarea name="description" id="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-success">Déclarer l'incident</button>
        <a href="{{ route('admin.incidents.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
