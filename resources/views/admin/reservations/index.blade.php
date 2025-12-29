@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des réservations</h1>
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
                <th>Logement</th>
                <th>Client</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Statut</th>
                <th>Date création</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservations as $reservation)
            <tr>
                <td>{{ $reservation->id }}</td>
                <td>{{ $reservation->logement->reference }} ({{ $reservation->logement->residence->name }})</td>
                <td>{{ $reservation->client->firstname }} {{ $reservation->client->lastname }}</td>
                <td>{{ \Carbon\Carbon::parse($reservation->date_debut)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}</td>
                <td>
                    @if($reservation->status === 'en_attente')
                        <span class="badge bg-warning">En attente</span>
                    @elseif($reservation->status === 'confirmee')
                        <span class="badge bg-success">Confirmée</span>
                    @elseif($reservation->status === 'annulee')
                        <span class="badge bg-danger">Annulée</span>
                    @else
                        <span class="badge bg-secondary">Expirée</span>
                    @endif
                </td>
                <td>{{ $reservation->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <a href="{{ route('admin.reservations.show', $reservation) }}" class="btn btn-info btn-sm">Afficher</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

