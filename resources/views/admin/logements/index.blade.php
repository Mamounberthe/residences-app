@extends('layouts.app')

@section('title', 'Logements - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item active">Logements</li>
@endsection

@section('page-title', 'Logements')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Logements</h1>
        <a href="{{ route('admin.logements.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Ajouter un logement
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Type</th>
                            <th>Résidence</th>
                            <th>Statut</th>
                            <th>Surface</th>
                            <th>Prix/Nuit</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logements as $logement)
                            <tr>
                                <td>{{ $logement->reference }}</td>
                                <td>{{ $logement->type }}</td>
                                <td>{{ $logement->residence?->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $logement->status === 'disponible' ? 'success' : ($logement->status === 'occupé' ? 'danger' : 'warning') }}">
                                        {{ $logement->status }}
                                    </span>
                                </td>
                                <td>{{ $logement->surface }} m²</td>
                                <td>{{ number_format($logement->prix_nuit, 0, ',', ' ') }} FCFA</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.logements.show', $logement) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.logements.edit', $logement) }}" 
                                           class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.logements.destroy', $logement) }}" 
                                              class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce logement ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
