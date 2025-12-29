@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nouveau paiement</h1>
    <form action="{{ route('admin.paiements.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="sejour_id" class="form-label">Séjour *</label>
            <select name="sejour_id" id="sejour_id" class="form-select" required>
                <option value="">Sélectionner un séjour</option>
                @foreach($sejours as $sejour)
                    <option value="{{ $sejour->id }}" {{ old('sejour_id') == $sejour->id ? 'selected' : '' }}>
                        Séjour #{{ $sejour->id }} - {{ $sejour->client->firstname }} {{ $sejour->client->lastname }} 
                        ({{ $sejour->logement->reference }} - {{ $sejour->logement->residence->name }})
                    </option>
                @endforeach
            </select>
            @error('sejour_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="montant" class="form-label">Montant (FCFA) *</label>
            <input type="number" step="0.01" name="montant" id="montant" class="form-control" required value="{{ old('montant') }}">
            @error('montant')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="date_paiement" class="form-label">Date de paiement *</label>
            <input type="date" name="date_paiement" id="date_paiement" class="form-control" required value="{{ old('date_paiement', date('Y-m-d')) }}">
            @error('date_paiement')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="mode_paiement" class="form-label">Mode de paiement *</label>
            <select name="mode_paiement" id="mode_paiement" class="form-select" required>
                <option value="">Sélectionner</option>
                <option value="especes" {{ old('mode_paiement') == 'especes' ? 'selected' : '' }}>Espèces</option>
                <option value="virement" {{ old('mode_paiement') == 'virement' ? 'selected' : '' }}>Virement</option>
                <option value="cheque" {{ old('mode_paiement') == 'cheque' ? 'selected' : '' }}>Chèque</option>
                <option value="carte" {{ old('mode_paiement') == 'carte' ? 'selected' : '' }}>Carte</option>
            </select>
            @error('mode_paiement')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="reference" class="form-label">Référence</label>
            <input type="text" name="reference" id="reference" class="form-control" value="{{ old('reference') }}">
        </div>
        <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea name="notes" id="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="{{ route('admin.paiements.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection

