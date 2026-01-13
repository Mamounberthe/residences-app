@extends('layouts.guest')

@section('title', 'Vérification du Contrat - ' . $contrat->reference)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header de vérification -->
            <div class="text-center mb-5">
                <div class="verification-icon mb-4">
                    @if($contrat->status === 'signe')
                        <i class="fas fa-shield-alt fa-4x text-success"></i>
                    @else
                        <i class="fas fa-exclamation-circle fa-4x text-warning"></i>
                    @endif
                </div>
                <h1 class="h2 mb-3">Vérification d'authenticité</h1>
                <p class="lead text-muted">
                    Contrat de location - Référence : {{ $contrat->reference }}
                </p>
            </div>

            <!-- Statut de vérification -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-qrcode"></i> Résultat de la vérification
                    </h6>
                </div>
                <div class="card-body text-center">
                    @if($contrat->status === 'signe')
                        <div class="alert alert-success" role="alert">
                            <h4 class="alert-heading">
                                <i class="fas fa-check-circle"></i> Contrat authentique et valide
                            </h4>
                            <p>
                                Ce contrat est authentique et a été signé électroniquement par toutes les parties.
                                Les informations ci-dessous confirment sa validité.
                            </p>
                            <hr>
                            <p class="mb-0">
                                <small class="text-muted">
                                    Hash de vérification : <code>{{ $contrat->hash_verification }}</code>
                                </small>
                            </p>
                        </div>
                    @else
                        <div class="alert alert-warning" role="alert">
                            <h4 class="alert-heading">
                                <i class="fas fa-exclamation-triangle"></i> Contrat non encore valide
                            </h4>
                            <p>
                                Ce contrat existe dans notre système mais n'est pas encore valide. 
                                Il doit être signé par toutes les parties pour être considéré comme authentique.
                            </p>
                            <hr>
                            <p class="mb-0">
                                <small class="text-muted">
                                    Statut actuel : {{ ucfirst(str_replace('_', ' ', $contrat->status)) }}
                                </small>
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Informations du contrat -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-file-contract"></i> Informations du contrat
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Informations générales</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Référence :</strong></td>
                                    <td>{{ $contrat->reference }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Type :</strong></td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $contrat->type_contrat)) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Statut :</strong></td>
                                    <td>
                                        @switch($contrat->status)
                                            @case('brouillon')
                                                <span class="badge badge-secondary">Brouillon</span>
                                                @break
                                            @case('en_attente_signature')
                                                <span class="badge badge-warning">En attente de signature</span>
                                                @break
                                            @case('signe')
                                                <span class="badge badge-success">Signé et valide</span>
                                                @break
                                            @case('resilie')
                                                <span class="badge badge-danger">Résilié</span>
                                                @break
                                            @default
                                                <span class="badge badge-secondary">{{ $contrat->status }}</span>
                                        @endswitch
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Date de création :</strong></td>
                                    <td>{{ $contrat->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Période et montant</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Date de début :</strong></td>
                                    <td>{{ $contrat->date_debut->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Date de fin :</strong></td>
                                    <td>{{ $contrat->date_fin->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Durée :</strong></td>
                                    <td>{{ $contrat->duree_jours }} jours</td>
                                </tr>
                                <tr>
                                    <td><strong>Montant total :</strong></td>
                                    <td class="text-success font-weight-bold">{{ $contrat->formatted_montant_total }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Signatures -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-signature"></i> Signatures
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Client</h6>
                            @if($contrat->date_signature_client)
                                <div class="alert alert-success mb-2">
                                    <i class="fas fa-check"></i> Signé le {{ $contrat->date_signature_client->format('d/m/Y à H:i') }}
                                </div>
                                <p><strong>Nom :</strong> {{ $contrat->client->firstname }} {{ $contrat->client->lastname }}</p>
                                <p><strong>Email :</strong> {{ $contrat->client->email }}</p>
                                @if($contrat->client->phone)
                                    <p><strong>Téléphone :</strong> {{ $contrat->client->phone }}</p>
                                @endif
                            @else
                                <div class="alert alert-warning mb-2">
                                    <i class="fas fa-clock"></i> En attente de signature
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Propriétaire</h6>
                            @if($contrat->date_signature_proprietaire)
                                <div class="alert alert-success mb-2">
                                    <i class="fas fa-check"></i> Signé le {{ $contrat->date_signature_proprietaire->format('d/m/Y à H:i') }}
                                </div>
                            @else
                                <div class="alert alert-warning mb-2">
                                    <i class="fas fa-clock"></i> En attente de signature
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    @if($contrat->is_fully_signed)
                        <hr>
                        <div class="text-center">
                            <span class="badge badge-success p-2">
                                <i class="fas fa-shield-alt"></i> Contrat entièrement signé et valide
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Logement -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-home"></i> Logement concerné
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Référence :</strong> {{ $contrat->logement->reference }}</p>
                            <p><strong>Type :</strong> {{ $contrat->logement->type }}</p>
                            <p><strong>Surface :</strong> {{ $contrat->logement->surface }} m²</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Résidence :</strong> {{ $contrat->logement->residence->name }}</p>
                            <p><strong>Adresse :</strong> {{ $contrat->logement->residence->address }}</p>
                            <p><strong>Ville :</strong> {{ $contrat->logement->residence->city }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations techniques -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-muted">
                        <i class="fas fa-cog"></i> Informations techniques de vérification
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>ID du contrat :</strong> #{{ $contrat->id }}</p>
                            <p><strong>Hash de vérification :</strong></p>
                            <code class="small text-break">{{ $contrat->hash_verification }}</code>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Date de création :</strong> {{ $contrat->created_at->format('d/m/Y H:i:s') }}</p>
                            <p><strong>Dernière modification :</strong> {{ $contrat->updated_at->format('d/m/Y H:i:s') }}</p>
                            <p><strong>URL de vérification :</strong></p>
                            <a href="{{ $contrat->verification_url }}" class="small text-break">{{ $contrat->verification_url }}</a>
                        </div>
                    </div>
                    
                    <hr>
                    <div class="text-center">
                        <small class="text-muted">
                            Cette page de vérification est accessible publiquement et permet de confirmer 
                            l'authenticité du contrat à tout moment. Les données sont horodatées et ne peuvent 
                            être modifiées après signature.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.verification-icon {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}
</style>
@endsection
