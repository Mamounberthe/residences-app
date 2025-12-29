@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Réservation - {{ $logement->reference }}</h1>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Détails du logement</h5>
                </div>
                <div class="card-body">
                    <p><strong>Résidence:</strong> {{ $logement->residence->name }}</p>
                    <p><strong>Référence:</strong> {{ $logement->reference }}</p>
                    <p><strong>Type:</strong> {{ $logement->type }}</p>
                    @if($logement->surface)
                        <p><strong>Surface:</strong> {{ $logement->surface }} m²</p>
                    @endif
                    @if($logement->prix_nuit)
                        <p><strong>Prix/nuit:</strong> {{ number_format($logement->prix_nuit, 0) }} FCFA</p>
                        @php
                            $jours = \Carbon\Carbon::parse($dateDebut)->diffInDays(\Carbon\Carbon::parse($dateFin));
                            $total = $logement->prix_nuit * $jours;
                        @endphp
                        <p><strong>Durée:</strong> {{ $jours }} nuit(s)</p>
                        <p><strong>Total estimé:</strong> <strong class="text-success">{{ number_format($total, 0) }} FCFA</strong></p>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informations de réservation</h5>
                </div>
                <div class="card-body">
                    <p><strong>Date d'arrivée:</strong> {{ \Carbon\Carbon::parse($dateDebut)->format('d/m/Y') }}</p>
                    <p><strong>Date de départ:</strong> {{ \Carbon\Carbon::parse($dateFin)->format('d/m/Y') }}</p>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Vos informations</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('reservation.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="logement_id" value="{{ $logement->id }}">
                        <input type="hidden" name="date_debut" value="{{ $dateDebut }}">
                        <input type="hidden" name="date_fin" value="{{ $dateFin }}">
                        
                        <div class="mb-3">
                            <label for="firstname" class="form-label">Prénom *</label>
                            <input type="text" name="firstname" id="firstname" class="form-control" required value="{{ old('firstname') }}">
                            @error('firstname')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="lastname" class="form-label">Nom *</label>
                            <input type="text" name="lastname" id="lastname" class="form-control" required value="{{ old('lastname') }}">
                            @error('lastname')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" name="email" id="email" class="form-control" required value="{{ old('email') }}">
                            @error('email')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Téléphone *</label>
                            <input type="text" name="phone" id="phone" class="form-control" required value="{{ old('phone') }}">
                            @error('phone')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="cin" class="form-label">CIN</label>
                            <input type="text" name="cin" id="cin" class="form-control" value="{{ old('cin') }}">
                        </div>
                        
                        <div class="mb-3">
                            <label for="commentaires" class="form-label">Commentaires</label>
                            <textarea name="commentaires" id="commentaires" class="form-control" rows="3">{{ old('commentaires') }}</textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Confirmer la réservation</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

