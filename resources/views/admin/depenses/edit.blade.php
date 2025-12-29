@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Éditer la dépense</h1>
    <form action="{{ route('admin.depenses.update', $depense) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="residence_id" class="form-label">Résidence</label>
                <select name="residence_id" id="residence_id" class="form-select">
                    <option value="">Sélectionner une résidence</option>
                    @foreach($residences as $residence)
                        <option value="{{ $residence->id }}" {{ old('residence_id', $depense->residence_id) == $residence->id ? 'selected' : '' }}>
                            {{ $residence->name }}
                        </option>
                    @endforeach
                </select>
                @error('residence_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="logement_id" class="form-label">Logement</label>
                <select name="logement_id" id="logement_id" class="form-select">
                    <option value="">Sélectionner un logement</option>
                    @foreach($logements as $logement)
                        <option value="{{ $logement->id }}" {{ old('logement_id', $depense->logement_id) == $logement->id ? 'selected' : '' }}>
                            {{ $logement->reference }} - {{ $logement->residence->name }}
                        </option>
                    @endforeach
                </select>
                @error('logement_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <small class="text-muted">Note : Vous devez sélectionner au moins une résidence ou un logement.</small>
        </div>
        <div class="mb-3">
            <label for="montant" class="form-label">Montant (FCFA) *</label>
            <input type="number" step="0.01" name="montant" id="montant" class="form-control" required value="{{ old('montant', $depense->montant) }}">
            @error('montant')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="date_depense" class="form-label">Date de dépense *</label>
            <input type="date" name="date_depense" id="date_depense" class="form-control" required value="{{ old('date_depense', $depense->date_depense) }}">
            @error('date_depense')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="categorie" class="form-label">Catégorie *</label>
            <select name="categorie" id="categorie" class="form-select" required>
                <option value="">Sélectionner</option>
                <option value="maintenance" {{ old('categorie', $depense->categorie) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                <option value="nettoyage" {{ old('categorie', $depense->categorie) == 'nettoyage' ? 'selected' : '' }}>Nettoyage</option>
                <option value="reparation" {{ old('categorie', $depense->categorie) == 'reparation' ? 'selected' : '' }}>Réparation</option>
                <option value="fournitures" {{ old('categorie', $depense->categorie) == 'fournitures' ? 'selected' : '' }}>Fournitures</option>
                <option value="autres" {{ old('categorie', $depense->categorie) == 'autres' ? 'selected' : '' }}>Autres</option>
            </select>
            @error('categorie')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description *</label>
            <textarea name="description" id="description" class="form-control" rows="3" required>{{ old('description', $depense->description) }}</textarea>
            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="fournisseur" class="form-label">Fournisseur</label>
            <input type="text" name="fournisseur" id="fournisseur" class="form-control" value="{{ old('fournisseur', $depense->fournisseur) }}">
        </div>
        <div class="mb-3">
            <label for="facture_reference" class="form-label">Référence facture</label>
            <input type="text" name="facture_reference" id="facture_reference" class="form-control" value="{{ old('facture_reference', $depense->facture_reference) }}">
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('admin.depenses.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection

