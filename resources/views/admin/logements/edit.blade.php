@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Éditer le logement</h1>
    <form action="{{ route('admin.logements.update', $logement) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="residence_id" class="form-label">Résidence</label>
            <select name="residence_id" id="residence_id" class="form-select" required>
                @foreach($residences as $residence)
                    <option value="{{ $residence->id }}" @selected(old('residence_id', $logement->residence_id)==$residence->id)>{{ $residence->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="reference" class="form-label">Référence</label>
            <input type="text" name="reference" id="reference" class="form-control" required value="{{ old('reference', $logement->reference) }}">
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <input type="text" name="type" id="type" class="form-control" required value="{{ old('type', $logement->type) }}">
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Statut</label>
            <select name="status" id="status" class="form-select" required>
                <option value="libre" @selected(old('status', $logement->status)=='libre')>Libre</option>
                <option value="occupe" @selected(old('status', $logement->status)=='occupe')>Occupé</option>
                <option value="maintenance" @selected(old('status', $logement->status)=='maintenance')>Maintenance</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="surface" class="form-label">Surface (m²)</label>
            <input type="number" name="surface" id="surface" class="form-control" value="{{ old('surface', $logement->surface) }}">
        </div>
        <div class="mb-3">
            <label for="prix_nuit" class="form-label">Prix / nuit</label>
            <input type="number" step="0.01" name="prix_nuit" id="prix_nuit" class="form-control" value="{{ old('prix_nuit', $logement->prix_nuit) }}">
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('admin.logements.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection

