@extends('layouts.guest')

@section('title', 'Vérification du Reçu - ' . $recu->reference)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header de vérification -->
            <div class="text-center mb-5">
                <div class="verification-icon mb-4">
                    @if($recu->status === 'valide')
                        <i class="fas fa-shield-alt fa-4x text-success"></i>
                    @else
                        <i class="fas fa-exclamation-circle fa-4x text-warning"></i>
                    @endif
                </div>
                <h1 class="h2 mb-3">Vérification d'authenticité</h1>
                <p class="lead text-muted">
                    Reçu de paiement - Référence : {{ $recu->reference }}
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
                    @if($recu->status === 'valide')
                        <div class="alert alert-success" role="alert">
                            <h4 class="alert-heading">
                                <i class="fas fa-check-circle"></i> Reçu authentique et valide
                            </h4>
                            <p>
                                Ce reçu est authentique et a été validé dans notre système. 
                                Les informations ci-dessous confirment sa validité.
                            </p>
                            <hr>
                            <p class="mb-0">
                                <small class="text-muted">
                                    Hash de vérification : <code>{{ $recu->hash_verification }}</code>
                                </small>
                            </p>
                        </div>
                    @else
                        <div class="alert alert-warning" role="alert">
                            <h4 class="alert-heading">
                                <i class="fas fa-exclamation-triangle"></i> Reçu non valide
                            </h4>
                            <p>
                                Ce reçu existe dans notre système mais n'est pas valide. 
                                Il peut avoir été annulé, remboursé ou être encore en brouillon.
                            </p>
                            <hr>
                            <p class="mb-0">
                                <small class="text-muted">
                                    Statut actuel : {{ ucfirst(str_replace('_', ' ', $recu->status)) }}
                                </small>
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Informations du reçu -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-receipt"></i> Informations du reçu
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Informations générales</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Référence :</strong></td>
                                    <td>{{ $recu->reference }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Type :</strong></td>
                                    <td>{{ ucfirst($recu->type_recu) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Statut :</strong></td>
                                    <td>
                                        @switch($recu->status)
                                            @case('brouillon')
                                                <span class="badge badge-secondary">Brouillon</span>
                                                @break
                                            @case('valide')
                                                <span class="badge badge-success">Valide</span>
                                                @break
                                            @case('annule')
                                                <span class="badge badge-danger">Annulé</span>
                                                @break
                                            @case('rembourse')
                                                <span class="badge badge-warning">Remboursé</span>
                                                @break
                                            @default
                                                <span class="badge badge-secondary">{{ $recu->status }}</span>
                                        @endswitch
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Date de paiement :</strong></td>
                                    <td>{{ $recu->date_paiement->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Montant et paiement</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Montant :</strong></td>
                                    <td class="text-success font-weight-bold">{{ $recu->formatted_montant }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Devise :</strong></td>
                                    <td>{{ $recu->devise }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Mode de paiement :</strong></td>
                                    <td>{{ ucfirst($recu->mode_paiement) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Référence paiement :</strong></td>
                                    <td>{{ $recu->reference_paiement ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    @if($recu->description_paiement)
                        <hr>
                        <h6 class="text-primary">Description</h6>
                        <p>{{ $recu->description_paiement }}</p>
                    @endif
                </div>
            </div>

            <!-- Parties concernées -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-users"></i> Parties concernées
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Émetteur</h6>
                            <p><strong>Nom :</strong> {{ $recu->emetteur_nom }}</p>
                            <p><strong>Adresse :</strong> {{ $recu->emetteur_adresse }}</p>
                            <p><strong>Téléphone :</strong> {{ $recu->emetteur_telephone }}</p>
                            <p><strong>Email :</strong> {{ $recu->emetteur_email }}</p>
                            @if($recu->emetteur_ninea)
                                <p><strong>NINEA :</strong> {{ $recu->emetteur_ninea }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Bénéficiaire</h6>
                            <p><strong>Nom :</strong> {{ $recu->beneficiaire_nom }}</p>
                            <p><strong>Adresse :</strong> {{ $recu->beneficiaire_adresse }}</p>
                            <p><strong>Téléphone :</strong> {{ $recu->beneficiaire_telephone }}</p>
                            <p><strong>Email :</strong> {{ $recu->beneficiaire_email }}</p>
                            @if($recu->beneficiaire_cin)
                                <p><strong>CIN :</strong> {{ $recu->beneficiaire_cin }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations complémentaires -->
            @if($recu->contrat || $recu->sejour)
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-home"></i> Informations de location
                        </h6>
                    </div>
                    <div class="card-body">
                        @if($recu->contrat)
                            <p><strong>Contrat associé :</strong> {{ $recu->contrat->reference }}</p>
                            <p><strong>Logement :</strong> {{ $recu->contrat->logement->reference }}</p>
                            <p><strong>Résidence :</strong> {{ $recu->contrat->logement->residence->name }}</p>
                        @endif
                        
                        @if($recu->sejour)
                            <p><strong>Séjour associé :</strong> #{{ $recu->sejour->id }}</p>
                            <p><strong>Période :</strong> {{ $recu->sejour->date_entree->format('d/m/Y') }} au {{ $recu->sejour->date_sortie_prevue->format('d/m/Y') }}</p>
                        @endif
                        
                        @if($recu->periode)
                            <p><strong>Période couverte :</strong> {{ $recu->periode }}</p>
                        @endif
                    </div>
                </div>
            @endif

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
                            <p><strong>ID du reçu :</strong> #{{ $recu->id }}</p>
                            <p><strong>Hash de vérification :</strong></p>
                            <code class="small text-break">{{ $recu->hash_verification }}</code>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Date de création :</strong> {{ $recu->created_at->format('d/m/Y H:i:s') }}</p>
                            <p><strong>Dernière modification :</strong> {{ $recu->updated_at->format('d/m/Y H:i:s') }}</p>
                            <p><strong>URL de vérification :</strong></p>
                            <a href="{{ $recu->verification_url }}" class="small text-break">{{ $recu->verification_url }}</a>
                        </div>
                    </div>
                    
                    @if($recu->date_validation)
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Date de validation :</strong> {{ $recu->date_validation->format('d/m/Y H:i') }}</p>
                                <p><strong>Validé par :</strong> {{ $recu->validePar->name ?? 'Système' }}</p>
                            </div>
                            <div class="col-md-6">
                                @if($recu->notes_validation)
                                    <p><strong>Notes de validation :</strong> {{ $recu->notes_validation }}</p>
                                @endif
                            </div>
                        </div>
                    @endif
                    
                    <hr>
                    <div class="text-center">
                        <small class="text-muted">
                            Cette page de vérification est accessible publiquement et permet de confirmer 
                            l'authenticité du reçu à tout moment. Les données sont horodatées et ne peuvent 
                            être modifiées après validation.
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
