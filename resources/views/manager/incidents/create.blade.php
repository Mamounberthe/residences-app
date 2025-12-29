@extends('layouts.app')

@section('title', 'Déclarer un incident - Manager')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('manager.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item"><a href="{{ route('manager.incidents.index') }}">Incidents</a></li>
<li class="breadcrumb-item active">Nouvel incident</li>
@endsection

@section('page-title', 'Déclarer un incident')

@section('content')
<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Nouvel incident
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('manager.incidents.store') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="logement_id" class="form-label">Logement concerné *</label>
                        <select class="form-control @error('logement_id') is-invalid @enderror"
                                id="logement_id" name="logement_id" required>
                            <option value="">Sélectionnez un logement</option>
                            @foreach($logements as $logement)
                                <option value="{{ $logement->id }}"
                                    {{ old('logement_id') == $logement->id ? 'selected' : '' }}>
                                    {{ $logement->reference }} - {{ $logement->residence->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('logement_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="sejour_id" class="form-label">Séjour concerné (optionnel)</label>
                        <select class="form-control @error('sejour_id') is-invalid @enderror"
                                id="sejour_id" name="sejour_id">
                            <option value="">Aucun séjour spécifique</option>
                            @foreach($sejours as $sejour)
                                <option value="{{ $sejour->id }}"
                                    {{ old('sejour_id') == $sejour->id ? 'selected' : '' }}>
                                    {{ $sejour->client->firstname }} {{ $sejour->client->lastname }}
                                    ({{ $sejour->logement->reference }})
                                </option>
                            @endforeach
                        </select>
                        @error('sejour_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="titre" class="form-label">Titre de l'incident *</label>
                    <input type="text" class="form-control @error('titre') is-invalid @enderror"
                           id="titre" name="titre" value="{{ old('titre') }}"
                           placeholder="Ex: Fuite d'eau dans la salle de bain" required>
                    @error('titre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description détaillée *</label>
                    <textarea class="form-control @error('description') is-invalid @enderror"
                              id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('manager.incidents.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Enregistrer l'incident
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
