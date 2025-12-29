@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Éditer la résidence</h1>
    <form action="{{ route('admin.residences.update', $residence) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nom</label>
            <input type="text" name="name" id="name" class="form-control" required value="{{ old('name', $residence->name) }}">
        </div>
        <div class="mb-3">
            <label for="address" class="form-label">Adresse</label>
            <input type="text" name="address" id="address" class="form-control" required value="{{ old('address', $residence->address) }}">
        </div>
        <div class="mb-3">
            <label for="city" class="form-label">Ville</label>
            <input type="text" name="city" id="city" class="form-control" required value="{{ old('city', $residence->city) }}">
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control">{{ old('description', $residence->description) }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('admin.residences.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection

