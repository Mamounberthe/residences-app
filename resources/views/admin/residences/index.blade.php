@extends('layouts.app')

@section('title', 'Résidences - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item active">Résidences</li>
@endsection

@section('page-title', 'Résidences')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Résidences</h1>
        <a href="{{ route('admin.residences.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Ajouter une résidence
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
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Adresse</th>
                            <th>Ville</th>
                            <th>Logements</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($residences as $residence)
                            <tr>
                                <td>{{ $residence->id }}</td>
                                <td>{{ $residence->name }}</td>
                                <td>{{ $residence->address }}</td>
                                <td>{{ $residence->city }}</td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $residence->logements_count ?? 0 }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.residences.show', $residence) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.residences.edit', $residence) }}" 
                                           class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.residences.destroy', $residence) }}" 
                                              class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette résidence ?')">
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
