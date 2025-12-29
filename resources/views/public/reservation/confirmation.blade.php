@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Réservation enregistrée</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Votre réservation a été enregistrée avec succès !</strong><br>
                        Numéro de réservation: <strong>#{{ $reservation->id }}</strong><br>
                        Statut: <span class="badge bg-warning">En attente de confirmation</span>
                    </div>
                    
                    <h5>Détails de la réservation</h5>
                    <hr>
                    <p><strong>Logement:</strong> {{ $reservation->logement->reference }} - {{ $reservation->logement->residence->name }}</p>
                    <p><strong>Type:</strong> {{ $reservation->logement->type }}</p>
                    <p><strong>Date d'arrivée:</strong> {{ \Carbon\Carbon::parse($reservation->date_debut)->format('d/m/Y') }}</p>
                    <p><strong>Date de départ:</strong> {{ \Carbon\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}</p>
                    <p><strong>Client:</strong> {{ $reservation->client->firstname }} {{ $reservation->client->lastname }}</p>
                    <p><strong>Email:</strong> {{ $reservation->client->email }}</p>
                    <p><strong>Téléphone:</strong> {{ $reservation->client->phone }}</p>
                    
                    @if($reservation->commentaires)
                        <p><strong>Commentaires:</strong> {{ $reservation->commentaires }}</p>
                    @endif
                    
                    <hr>
                    <p class="text-muted">
                        <small>
                            Votre réservation est en attente de confirmation par l'administration. 
                            Vous recevrez un email de confirmation une fois votre réservation validée.
                        </small>
                    </p>
                    
                    <div class="mt-4">
                        <a href="{{ route('reservation.index') }}" class="btn btn-primary">Nouvelle recherche</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

