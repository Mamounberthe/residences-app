@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des paiements</h1>
    <a href="{{ route('admin.paiements.create') }}" class="btn btn-primary mb-3">Nouveau paiement</a>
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
                <th>Séjour</th>
                <th>Client</th>
                <th>Montant</th>
                <th>Date</th>
                <th>Mode</th>
                <th>Référence</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($paiements as $paiement)
            <tr>
                <td>{{ $paiement->id }}</td>
                <td>Séjour #{{ $paiement->sejour->id }} - {{ $paiement->sejour->logement->reference }}</td>
                <td>{{ $paiement->sejour->client->firstname }} {{ $paiement->sejour->client->lastname }}</td>
                <td>{{ number_format($paiement->montant, 2) }} FCFA</td>
                <td>{{ $paiement->date_paiement }}</td>
                <td>{{ ucfirst($paiement->mode_paiement) }}</td>
                <td>{{ $paiement->reference ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.paiements.show', $paiement) }}" class="btn btn-info btn-sm">Afficher</a>
                    <a href="{{ route('admin.paiements.edit', $paiement) }}" class="btn btn-warning btn-sm">Éditer</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

