@extends('layouts.app')

@section('title', 'Détails du Contrat - ' . $contrat->reference)

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('client.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item"><a href="{{ route('client.contrats.index') }}">Mes Contrats</a></li>
<li class="breadcrumb-item active">{{ $contrat->reference }}</li>
@endsection

@section('page-title', 'Contrat ' . $contrat->reference)
@section('page-subtitle', 'Détails et gestion du contrat')

@section('content')
<div class="container-fluid">
    <!-- Alertes -->
    @if($contrat->canBeSigned() && !$contrat->date_signature_client)
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Action requise :</strong> Ce contrat attend votre signature pour être valide.
            <a href="{{ route('client.contrats.sign', $contrat->hash_verification) }}" class="btn btn-sm btn-warning ml-2">
                <i class="fas fa-signature"></i> Signer maintenant
            </a>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if($contrat->is_fully_signed)
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i>
            <strong>Félicitations !</strong> Ce contrat est complètement signé et valide.
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <!-- Informations principales -->
    <div class="row mb-4">
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du contrat</h6>
                    <div>
                        @if($contrat->chemin_pdf)
                            <a href="{{ route('client.contrats.download', $contrat) }}" class="btn btn-sm btn-success">
                                <i class="fas fa-download"></i> Télécharger PDF
                            </a>
                        @endif
                        <a href="{{ route('contrats.verify', $contrat->hash_verification) }}" class="btn btn-sm btn-info" target="_blank">
                            <i class="fas fa-qrcode"></i> Vérifier
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Référence</h6>
                            <p><strong>{{ $contrat->reference }}</strong></p>
                            
                            <h6 class="text-primary">Type de contrat</h6>
                            <p>
                                <span class="badge badge-{{ $contrat->type_contrat === 'standard' ? 'primary' : ($contrat->type_contrat === 'court_terme' ? 'info' : 'warning') }}">
                                    {{ ucfirst(str_replace('_', ' ', $contrat->type_contrat)) }}
                                </span>
                            </p>
                            
                            <h6 class="text-primary">Statut</h6>
                            <p>
                                @switch($contrat->status)
                                    @case('brouillon')
                                        <span class="badge badge-secondary">Brouillon</span>
                                        @break
                                    @case('en_attente_signature')
                                        <span class="badge badge-warning">
                                            <i class="fas fa-clock"></i> En attente de signature
                                        </span>
                                        @break
                                    @case('signe')
                                        @if($contrat->is_expired)
                                            <span class="badge badge-danger">Expiré</span>
                                        @else
                                            <span class="badge badge-success">
                                                <i class="fas fa-check"></i> Signé et valide
                                            </span>
                                        @endif
                                        @break
                                    @case('resilie')
                                        <span class="badge badge-danger">Résilié</span>
                                        @break
                                    @default
                                        <span class="badge badge-secondary">{{ $contrat->status }}</span>
                                @endswitch
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Période de location</h6>
                            <p>
                                <i class="fas fa-calendar-alt"></i>
                                Du <strong>{{ $contrat->date_debut->format('d/m/Y') }}</strong><br>
                                au <strong>{{ $contrat->date_fin->format('d/m/Y') }}</strong>
                            </p>
                            
                            <h6 class="text-primary">Durée</h6>
                            <p>{{ $contrat->duree_jours }} jours ({{ number_format($contrat->duree_mois, 1) }} mois)</p>
                            
                            <h6 class="text-primary">Montant total</h6>
                            <p class="h4 text-success">{{ $contrat->formatted_montant_total }}</p>
                        </div>
                    </div>
                    
                    @if($contrat->conditions_particulieres)
                        <hr>
                        <h6 class="text-primary">Conditions particulières</h6>
                        <p>{{ $contrat->conditions_particulieres }}</p>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-lg-5">
            <!-- Carte du logement -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Logement</h6>
                </div>
                <div class="card-body">
                    <h5>{{ $contrat->logement->reference }}</h5>
                    <p class="text-muted">{{ $contrat->logement->residence->name }}</p>
                    <p class="text-muted">{{ $contrat->logement->residence->address }}, {{ $contrat->logement->residence->city }}</p>
                    
                    <hr>
                    
                    <p><strong>Type :</strong> {{ $contrat->logement->type }}</p>
                    <p><strong>Surface :</strong> {{ $contrat->logement->surface }} m²</p>
                    @if($contrat->logement->meuble)
                        <p><strong>Meublé :</strong> <span class="badge badge-success">Oui</span></p>
                    @endif
                </div>
            </div>
            
            <!-- Carte de signature -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Signatures</h6>
                </div>
                <div class="card-body">
                    <!-- Signature client -->
                    <div class="mb-3">
                        <h6 class="text-primary">Votre signature</h6>
                        @if($contrat->date_signature_client)
                            <span class="badge badge-success">
                                <i class="fas fa-check"></i> Signé le {{ $contrat->date_signature_client->format('d/m/Y H:i') }}
                            </span>
                        @else
                            <span class="badge badge-warning">
                                <i class="fas fa-clock"></i> En attente
                            </span>
                            @if($contrat->canBeSigned())
                                <br><a href="{{ route('client.contrats.sign', $contrat->hash_verification) }}" class="btn btn-sm btn-primary mt-2">
                                    <i class="fas fa-signature"></i> Signer maintenant
                                </a>
                            @endif
                        @endif
                    </div>
                    
                    <!-- Signature propriétaire -->
                    <div>
                        <h6 class="text-primary">Signature propriétaire</h6>
                        @if($contrat->date_signature_proprietaire)
                            <span class="badge badge-success">
                                <i class="fas fa-check"></i> Signé le {{ $contrat->date_signature_proprietaire->format('d/m/Y H:i') }}
                            </span>
                        @else
                            <span class="badge badge-warning">
                                <i class="fas fa-clock"></i> En attente
                            </span>
                        @endif
                    </div>
                    
                    @if($contrat->is_fully_signed)
                        <hr>
                        <div class="text-center">
                            <span class="badge badge-success p-2">
                                <i class="fas fa-shield-alt"></i> Contrat valide et authentifié
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Détails financiers -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Détails financiers</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <p><strong>Loyer mensuel :</strong></p>
                            <p><strong>Caution :</strong></p>
                            <p><strong>Mode de paiement :</strong></p>
                        </div>
                        <div class="col-6 text-right">
                            <p>{{ number_format($contrat->montant_total / $contrat->duree_mois, 0, ',', ' ') }} FCFA</p>
                            <p>{{ $contrat->formatted_caution }}</p>
                            <p>{{ ucfirst($contrat->mode_paiement) }}</p>
                        </div>
                    </div>
                    
                    @if($contrat->clauses_specifiques)
                        <hr>
                        <h6 class="text-primary">Clauses spécifiques</h6>
                        <ul>
                            @foreach($contrat->clauses_specifiques as $clause)
                                <li>{{ $clause }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Vérification</h6>
                </div>
                <div class="card-body text-center">
                    @if($contrat->qr_code_path)
                        <img src="{{ Storage::url($contrat->qr_code_path) }}" alt="QR Code de vérification" class="img-fluid mb-3" style="max-width: 150px;">
                        <p class="text-muted">
                            Scannez ce QR code pour vérifier l'authenticité du contrat
                        </p>
                    @endif
                    
                    <p class="mb-2">
                        <strong>Hash de vérification :</strong>
                    </p>
                    <code class="small text-break">{{ $contrat->hash_verification }}</code>
                    
                    <div class="mt-3">
                        <a href="{{ $contrat->verification_url }}" class="btn btn-sm btn-outline-info" target="_blank">
                            <i class="fas fa-external-link-alt"></i> Vérifier en ligne
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
