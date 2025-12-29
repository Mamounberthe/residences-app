@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détail du séjour</h1>
    <div class="card">
        <div class="card-body">
            <h4>Séjour #{{ $sejour->id }}</h4>
            <hr>
            <p><b>Logement :</b> {{ $sejour->logement->reference }} - {{ $sejour->logement->residence->name }}</p>
            <p><b>Client :</b> {{ $sejour->client->firstname }} {{ $sejour->client->lastname }}</p>
            <p><b>Email :</b> {{ $sejour->client->email ?? '-' }}</p>
            <p><b>Téléphone :</b> {{ $sejour->client->phone ?? '-' }}</p>
            <hr>
            <p><b>Date d'entrée :</b> {{ $sejour->date_entree }}</p>
            <p><b>Date de sortie prévue :</b> {{ $sejour->date_sortie_prevue }}</p>
            <p><b>Date de sortie effective :</b> {{ $sejour->date_sortie_effective ?? 'Non encore sorti' }}</p>
            <p><b>Statut :</b>
                @if($sejour->status === 'actif')
                    <span class="badge bg-success">Actif</span>
                @else
                    <span class="badge bg-secondary">Clos</span>
                @endif
            </p>
            @if($sejour->observations)
                <p><b>Observations :</b> {{ $sejour->observations }}</p>
            @endif
        </div>
    </div>
    <div class="mt-3">
        @if($sejour->status === 'actif')
            <a href="{{ route('admin.sejours.edit', $sejour) }}" class="btn btn-warning">Éditer</a>
            <form action="{{ route('admin.sejours.cloturer', $sejour) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir clôturer ce séjour ?')">Clôturer le séjour</button>
            </form>
        @endif
        <a href="{{ route('admin.sejours.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>
</div>
@endsection

