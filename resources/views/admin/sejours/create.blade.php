@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nouveau séjour</h1>
    <form action="{{ route('admin.sejours.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="logement_id" class="form-label">Logement *</label>
            <select name="logement_id" id="logement_id" class="form-select" required>
                <option value="">Sélectionner un logement</option>
                @foreach($logements as $logement)
                    <option value="{{ $logement->id }}" {{ old('logement_id') == $logement->id ? 'selected' : '' }}>
                        {{ $logement->reference }} - {{ $logement->residence->name }} ({{ $logement->type }})
                    </option>
                @endforeach
            </select>
            @error('logement_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="client_id" class="form-label">Client *</label>
            <select name="client_id" id="client_id" class="form-select" required>
                <option value="">Sélectionner un client</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                        {{ $client->firstname }} {{ $client->lastname }}
                    </option>
                @endforeach
            </select>
            @error('client_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="date_entree" class="form-label">Date d'entrée *</label>
            <input type="date" name="date_entree" id="date_entree" class="form-control" required value="{{ old('date_entree') }}">
            @error('date_entree')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="date_sortie_prevue" class="form-label">Date de sortie prévue *</label>
            <input type="date" name="date_sortie_prevue" id="date_sortie_prevue" class="form-control" required value="{{ old('date_sortie_prevue') }}">
            @error('date_sortie_prevue')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="observations" class="form-label">Observations</label>
            <textarea name="observations" id="observations" class="form-control" rows="3">{{ old('observations') }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Créer</button>
        <a href="{{ route('admin.sejours.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection

