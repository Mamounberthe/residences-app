@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des dépenses</h1>
    <a href="{{ route('admin.depenses.create') }}" class="btn btn-primary mb-3">Nouvelle dépense</a>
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
                <th>Résidence/Logement</th>
                <th>Montant</th>
                <th>Date</th>
                <th>Catégorie</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($depenses as $depense)
            <tr>
                <td>{{ $depense->id }}</td>
                <td>
                    @if($depense->logement)
                        {{ $depense->logement->reference }} ({{ $depense->logement->residence->name }})
                    @elseif($depense->residence)
                        {{ $depense->residence->name }} (Résidence)
                    @else
                        -
                    @endif
                </td>
                <td>{{ number_format($depense->montant, 2) }} FCFA</td>
                <td>{{ $depense->date_depense }}</td>
                <td>{{ ucfirst($depense->categorie) }}</td>
                <td>{{ Str::limit($depense->description, 50) }}</td>
                <td>
                    <a href="{{ route('admin.depenses.show', $depense) }}" class="btn btn-info btn-sm">Afficher</a>
                    <a href="{{ route('admin.depenses.edit', $depense) }}" class="btn btn-warning btn-sm">Éditer</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

