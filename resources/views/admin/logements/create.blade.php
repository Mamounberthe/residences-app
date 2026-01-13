@extends('layouts.app')

@section('title', 'Ajouter un logement - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('admin.logements.index') }}" class="text-decoration-none">Logements</a>
</li>
<li class="breadcrumb-item active">Ajouter</li>
@endsection

@section('page-title', 'Ajouter un logement')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Nouveau logement</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.logements.store') }}">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="residence_id" class="form-label">Résidence *</label>
                        <select class="form-select @error('residence_id') is-invalid @enderror"
                                id="residence_id" name="residence_id" required>
                            <option value="">Sélectionner une résidence</option>
                            @foreach($residences as $residence)
                                <option value="{{ $residence->id }}" @selected(old('residence_id') == $residence->id)>
                                    {{ $residence->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('residence_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="reference" class="form-label">Référence *</label>
                        <input type="text" class="form-control @error('reference') is-invalid @enderror"
                               id="reference" name="reference" value="{{ old('reference') }}" required>
                        @error('reference')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="type" class="form-label">Type *</label>
                        <select class="form-select @error('type') is-invalid @enderror"
                                id="type" name="type" required>
                            <option value="">Sélectionner un type</option>
                            <option value="studio" @selected(old('type') == 'studio')>Studio</option>
                            <option value="T1" @selected(old('type') == 'T1')>T1</option>
                            <option value="T2" @selected(old('type') == 'T2')>T2</option>
                            <option value="T3" @selected(old('type') == 'T3')>T3</option>
                            <option value="T4" @selected(old('type') == 'T4')>T4</option>
                            <option value="duplex" @selected(old('type') == 'duplex')>Duplex</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label">Statut *</label>
                        <select class="form-select @error('status') is-invalid @enderror"
                                id="status" name="status" required>
                            <option value="disponible" @selected(old('status') == 'disponible')>Disponible</option>
                            <option value="occupé" @selected(old('status') == 'occupé')>Occupé</option>
                            <option value="maintenance" @selected(old('status') == 'maintenance')>Maintenance</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="surface" class="form-label">Surface (m²)</label>
                        <input type="number" step="0.01" class="form-control @error('surface') is-invalid @enderror"
                               id="surface" name="surface" value="{{ old('surface') }}">
                        @error('surface')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="prix_nuit" class="form-label">Prix par nuit (FCFA) *</label>
                        <input type="number" step="0.01" class="form-control @error('prix_nuit') is-invalid @enderror"
                               id="prix_nuit" name="prix_nuit" value="{{ old('prix_nuit') }}" required>
                        @error('prix_nuit')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror"
                              id="description" name="description" rows="4">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.logements.index') }}" class="btn btn-secondary me-2">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
