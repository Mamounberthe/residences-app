@extends('layouts.app')

@section('title', 'Ajouter une résidence - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('admin.residences.index') }}" class="text-decoration-none">Résidences</a>
</li>
<li class="breadcrumb-item active">Ajouter</li>
@endsection

@section('page-title', 'Ajouter une résidence')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Nouvelle résidence</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.residences.store') }}">
                @csrf
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nom de la résidence *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="city" class="form-label">Ville *</label>
                        <input type="text" class="form-control @error('city') is-invalid @enderror" 
                               id="city" name="city" value="{{ old('city') }}" required>
                        @error('city')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="address" class="form-label">Adresse complète *</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" 
                               id="address" name="address" value="{{ old('address') }}" required>
                        @error('address')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="postal_code" class="form-label">Code postal</label>
                        <input type="text" class="form-control @error('postal_code') is-invalid @enderror" 
                               id="postal_code" name="postal_code" value="{{ old('postal_code') }}">
                        @error('postal_code')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="country" class="form-label">Pays</label>
                        <input type="text" class="form-control @error('country') is-invalid @enderror" 
                               id="country" name="country" value="{{ old('country') }}">
                        @error('country')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Téléphone</label>
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" name="phone" value="{{ old('phone') }}">
                        @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}">
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="capacity" class="form-label">Capacité totale (logements)</label>
                        <input type="number" class="form-control @error('capacity') is-invalid @enderror" 
                               id="capacity" name="capacity" value="{{ old('capacity') }}" min="1">
                        @error('capacity')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="type" class="form-label">Type de résidence</label>
                        <select class="form-select @error('type') is-invalid @enderror" 
                                id="type" name="type">
                            <option value="">Sélectionner un type</option>
                            <option value="residentiel" @selected(old('type') == 'residentiel')>Résidentiel</option>
                            <option value="commercial" @selected(old('type') == 'commercial')>Commercial</option>
                            <option value="mixte" @selected(old('type') == 'mixte')>Mixte</option>
                        </select>
                        @error('type')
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

                <div class="mb-3">
                    <label for="facilities" class="form-label">Équipements et services</label>
                    <textarea class="form-control @error('facilities') is-invalid @enderror" 
                              id="facilities" name="facilities" rows="3" 
                              placeholder="Ex: Parking, Piscine, Sécurité 24/7, WiFi...">{{ old('facilities') }}</textarea>
                    <small class="form-text text-muted">Listez les équipements et services disponibles</small>
                    @error('facilities')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="rules" class="form-label">Règlement intérieur</label>
                    <textarea class="form-control @error('rules') is-invalid @enderror" 
                              id="rules" name="rules" rows="4" 
                              placeholder="Ex: Interdiction de fumer, Animaux non autorisés...">{{ old('rules') }}</textarea>
                    <small class="form-text text-muted">Règles et restrictions de la résidence</small>
                    @error('rules')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="status" class="form-label">Statut *</label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="">Sélectionner un statut</option>
                            <option value="actif" @selected(old('status') == 'actif')>Actif</option>
                            <option value="inactif" @selected(old('status') == 'inactif')>Inactif</option>
                            <option value="maintenance" @selected(old('status') == 'maintenance')>En maintenance</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="photo" class="form-label">Photo de la résidence</label>
                        <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                               id="photo" name="photo" accept="image/*">
                        <small class="form-text text-muted">Formats acceptés: JPG, PNG, GIF (Max: 2MB)</small>
                        @error('photo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.residences.index') }}" class="btn btn-secondary me-2">
                        <i class="fas fa-times me-2"></i>
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Enregistrer la résidence
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection