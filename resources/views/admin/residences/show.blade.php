@extends('layouts.app')

@section('title', 'Détails de la résidence - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('admin.residences.index') }}" class="text-decoration-none">Résidences</a>
</li>
<li class="breadcrumb-item active">Détails</li>
@endsection

@section('page-title', 'Détails de la résidence')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">{{ $residence->name }}</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h6>Informations générales</h6>
                    <p><strong>Nom:</strong> {{ $residence->name }}</p>
                    <p><strong>Adresse:</strong> {{ $residence->address }}</p>
                    <p><strong>Ville:</strong> {{ $residence->city }}</p>
                    @if($residence->description)
                        <p><strong>Description:</strong> {{ $residence->description }}</p>
                    @endif
                </div>
                <div class="col-md-4">
                    <div class="d-flex justify-content-end mb-3">
                        <a href="{{ route('admin.residences.edit', $residence) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="{{ route('admin.residences.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
