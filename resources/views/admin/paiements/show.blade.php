@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détail du paiement</h1>
    <div class="card">
        <div class="card-body">
            <h4>Paiement #{{ $paiement->id }}</h4>
            <hr>
            <p><b>Séjour :</b> #{{ $paiement->sejour->id }} - {{ $paiement->sejour->logement->reference }} ({{ $paiement->sejour->logement->residence->name }})</p>
            <p><b>Client :</b> {{ $paiement->sejour->client->firstname }} {{ $paiement->sejour->client->lastname }}</p>
            <hr>
            <p><b>Montant :</b> {{ number_format($paiement->montant, 2) }} FCFA</p>
            <p><b>Date de paiement :</b> {{ $paiement->date_paiement }}</p>
            <p><b>Mode de paiement :</b> {{ ucfirst($paiement->mode_paiement) }}</p>
            @if($paiement->reference)
                <p><b>Référence :</b> {{ $paiement->reference }}</p>
            @endif
            @if($paiement->notes)
                <p><b>Notes :</b> {{ $paiement->notes }}</p>
            @endif
        </div>
    </div>
    <div class="mt-3">
        <a href="{{ route('admin.paiements.edit', $paiement) }}" class="btn btn-warning">Éditer</a>
        <a href="{{ route('admin.paiements.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>
</div>
@endsection

