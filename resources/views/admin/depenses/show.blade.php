@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détail de la dépense</h1>
    <div class="card">
        <div class="card-body">
            <h4>Dépense #{{ $depense->id }}</h4>
            <hr>
            @if($depense->logement)
                <p><b>Logement :</b> {{ $depense->logement->reference }} - {{ $depense->logement->residence->name }}</p>
            @endif
            @if($depense->residence)
                <p><b>Résidence :</b> {{ $depense->residence->name }}</p>
            @endif
            <hr>
            <p><b>Montant :</b> {{ number_format($depense->montant, 2) }} FCFA</p>
            <p><b>Date de dépense :</b> {{ $depense->date_depense }}</p>
            <p><b>Catégorie :</b> {{ ucfirst($depense->categorie) }}</p>
            <p><b>Description :</b> {{ $depense->description }}</p>
            @if($depense->fournisseur)
                <p><b>Fournisseur :</b> {{ $depense->fournisseur }}</p>
            @endif
            @if($depense->facture_reference)
                <p><b>Référence facture :</b> {{ $depense->facture_reference }}</p>
            @endif
        </div>
    </div>
    <div class="mt-3">
        <a href="{{ route('admin.depenses.edit', $depense) }}" class="btn btn-warning">Éditer</a>
        <a href="{{ route('admin.depenses.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>
</div>
@endsection

