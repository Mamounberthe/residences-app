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
                        <select class="form-select @error('residence_id') ? 'is-invalid' : ''" 
                                id="residence_id" name="residence_id" required>
                            <option value="">Sélectionner une résidence</option>
                            @foreach($residences as $residence)
                                <option value="{{ $residence->id }}" 
                                        {{ old('residence_id') == $residence->id ? 'selected' : '' }}>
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
                        <input type="text" class="form-control @error('reference') ? 'is-invalid' : ''" 
                               id="reference" name="reference" value="{{ old('reference') }}" required>
                        @error('reference')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="type" class="form-label">Type *</label>
                        <select class="form-select @error('type') ? 'is-invalid' : ''" 
                                id="type" name="type" required>
                            <option value="">Sélectionner un type</option>
                            <option value="studio" {{ old('type') == 'studio' ? 'selected' : '' }}>Studio</option>
                            <option value="T1" {{ old('type') == 'T1' ? 'selected' : '' }}>T1</option>
                            <option value="T2" {{ old('type') == 'T2' ? 'selected' : '' }}>T2</option>
                            <option value="T3" {{ old('type') == 'T3' ? 'selected' : '' }}>T3</option>
                            <option value="T4" {{ old('type') == 'T4' ? 'selected' : '' }}>T4</option>
                            <option value="duplex" {{ old('type') == 'duplex' ? 'selected' : '' }}>Duplex</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label">Statut *</label>
                        <select class="form-select @error('status') ? 'is-invalid' : ''" 
                                id="status" name="status" required>
                            <option value="disponible" {{ old('status') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                            <option value="occupé" {{ old('status') == 'occupé' ? 'selected' : '' }}>Occupé</option>
                            <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="surface" class="form-label">Surface (m²)</label>
                        <input type="number" step="0.01" class="form-control @error('surface') ? 'is-invalid' : ''" 
                               id="surface" name="surface" value="{{ old('surface') }}">
                        @error('surface')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="prix_nuit" class="form-label">Prix par nuit (FCFA) *</label>
                        <input type="number" step="0.01" class="form-control @error('prix_nuit') ? 'is-invalid' : ''" 
                               id="prix_nuit" name="prix_nuit" value="{{ old('prix_nuit') }}" required>
                        @error('prix_nuit')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') ? 'is-invalid' : ''" 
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
