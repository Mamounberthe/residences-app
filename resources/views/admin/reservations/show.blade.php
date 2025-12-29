@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détail de la réservation #{{ $reservation->id }}</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    <div class="card mb-3">
        <div class="card-body">
            <h4>Informations de la réservation</h4>
            <hr>
            <p><b>Statut:</b> 
                @if($reservation->status === 'en_attente')
                    <span class="badge bg-warning">En attente</span>
                @elseif($reservation->status === 'confirmee')
                    <span class="badge bg-success">Confirmée</span>
                @elseif($reservation->status === 'annulee')
                    <span class="badge bg-danger">Annulée</span>
                @else
                    <span class="badge bg-secondary">Expirée</span>
                @endif
            </p>
            <p><b>Date de création:</b> {{ $reservation->created_at->format('d/m/Y H:i') }}</p>
            <p><b>Date d'arrivée:</b> {{ \Carbon\Carbon::parse($reservation->date_debut)->format('d/m/Y') }}</p>
            <p><b>Date de départ:</b> {{ \Carbon\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}</p>
            @if($reservation->commentaires)
                <p><b>Commentaires:</b> {{ $reservation->commentaires }}</p>
            @endif
        </div>
    </div>
    
    <div class="card mb-3">
        <div class="card-body">
            <h4>Logement</h4>
            <hr>
            <p><b>Résidence:</b> {{ $reservation->logement->residence->name }}</p>
            <p><b>Référence:</b> {{ $reservation->logement->reference }}</p>
            <p><b>Type:</b> {{ $reservation->logement->type }}</p>
            @if($reservation->logement->prix_nuit)
                <p><b>Prix/nuit:</b> {{ number_format($reservation->logement->prix_nuit, 0) }} FCFA</p>
            @endif
        </div>
    </div>
    
    <div class="card mb-3">
        <div class="card-body">
            <h4>Client</h4>
            <hr>
            <p><b>Nom:</b> {{ $reservation->client->firstname }} {{ $reservation->client->lastname }}</p>
            <p><b>Email:</b> {{ $reservation->client->email }}</p>
            <p><b>Téléphone:</b> {{ $reservation->client->phone }}</p>
            @if($reservation->client->cin)
                <p><b>CIN:</b> {{ $reservation->client->cin }}</p>
            @endif
        </div>
    </div>
    
    <div class="mt-3">
        @if($reservation->status === 'en_attente')
            <form action="{{ route('admin.reservations.confirmer', $reservation) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success" onclick="return confirm('Confirmer cette réservation ?')">Confirmer la réservation</button>
            </form>
            <form action="{{ route('admin.reservations.annuler', $reservation) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger" onclick="return confirm('Annuler cette réservation ?')">Annuler la réservation</button>
            </form>
        @endif
        
        @if($reservation->status === 'confirmee')
            <form action="{{ route('admin.reservations.convertir-sejour', $reservation) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-primary" onclick="return confirm('Convertir cette réservation en séjour ? Le logement sera marqué comme occupé.')">Convertir en séjour</button>
            </form>
        @endif
        
        <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>
</div>
@endsection

