@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des incidents</h1>
    <a href="{{ route('admin.incidents.create') }}" class="btn btn-primary mb-3">Déclarer un incident</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Logement</th>
                <th>Séjour</th>
                <th>Statut</th>
                <th>Déclaré par</th>
                <th>Date déclaration</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($incidents as $incident)
            <tr>
                <td>{{ $incident->id }}</td>
                <td>{{ $incident->titre }}</td>
                <td>{{ $incident->logement->reference }} ({{ $incident->logement->residence->name }})</td>
                <td>
                    @if($incident->sejour)
                        Séjour #{{ $incident->sejour->id }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($incident->status === 'ouvert')
                        <span class="badge bg-danger">Ouvert</span>
                    @elseif($incident->status === 'en_cours')
                        <span class="badge bg-warning">En cours</span>
                    @else
                        <span class="badge bg-success">Résolu</span>
                    @endif
                </td>
                <td>{{ $incident->user->name ?? '-' }}</td>
                <td>{{ $incident->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <a href="{{ route('admin.incidents.show', $incident) }}" class="btn btn-info btn-sm">Afficher</a>
                    @if($incident->status !== 'resolu')
                        <a href="{{ route('admin.incidents.edit', $incident) }}" class="btn btn-warning btn-sm">Éditer</a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
