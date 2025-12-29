@extends('layouts.app')

@section('title', 'Détails du logement - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('admin.logements.index') }}" class="text-decoration-none">Logements</a>
</li>
<li class="breadcrumb-item active">Détails</li>
@endsection

@section('page-title', 'Détails du logement')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">{{ $logement->reference }}</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h6>Informations générales</h6>
                    <p><strong>Référence:</strong> {{ $logement->reference }}</p>
                    <p><strong>Type:</strong> {{ $logement->type }}</p>
                    <p><strong>Statut:</strong> 
                        <span class="badge bg-{{ $logement->status === 'disponible' ? 'success' : ($logement->status === 'occupé' ? 'danger' : 'warning') }}">
                            {{ $logement->status }}
                        </span>
                    </p>
                    <p><strong>Résidence:</strong> {{ $logement->residence?->name }}</p>
                    @if($logement->surface)
                        <p><strong>Surface:</strong> {{ $logement->surface }} m²</p>
                    @endif
                    <p><strong>Prix par nuit:</strong> {{ number_format($logement->prix_nuit, 0, ',', ' ') }} FCFA</p>
                    @if($logement->description)
                        <p><strong>Description:</strong> {{ $logement->description }}</p>
                    @endif
                </div>
                <div class="col-md-4">
                    <div class="d-flex justify-content-end mb-3">
                        <a href="{{ route('admin.logements.edit', $logement) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="{{ route('admin.logements.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
