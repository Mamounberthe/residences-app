@extends('layouts.app')

@section('title', 'Détails du Reçu - ' . $recu->reference)

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('client.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item"><a href="{{ route('client.recus.index') }}">Mes Reçus</a></li>
<li class="breadcrumb-item active">{{ $recu->reference }}</li>
@endsection

@section('page-title', 'Reçu ' . $recu->reference)
@section('page-subtitle', 'Détails du reçu de paiement')

@section('content')
<div class="container-fluid">
    <!-- Alertes -->
    @if($recu->is_valid)
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i>
            <strong>Reçu valide :</strong> Ce reçu est authentifié et valide.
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
                    <h6 class="m-0 font-weight-bold text-primary">Informations du reçu</h6>
                    <div>
                        @if($recu->has_pdf)
                            <a href="{{ route('client.recus.download', $recu) }}" class="btn btn-sm btn-success">
                                <i class="fas fa-download"></i> Télécharger PDF
                            </a>
                        @endif
                        <a href="{{ route('recus.verify', $recu->hash_verification) }}" class="btn btn-sm btn-info" target="_blank">
                            <i class="fas fa-qrcode"></i> Vérifier
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Référence</h6>
                            <p><strong>{{ $recu->reference }}</strong></p>
                            
                            <h6 class="text-primary">Type de reçu</h6>
                            <p>
                                <span class="badge badge-{{ $recu->type_recu === 'acompte' ? 'primary' : ($recu->type_recu === 'solde' ? 'success' : ($recu->type_recu === 'caution' ? 'warning' : 'info')) }}">
                                    {{ ucfirst($recu->type_recu) }}
                                </span>
                            </p>
                            
                            <h6 class="text-primary">Statut</h6>
                            <p>
                                @switch($recu->status)
                                    @case('brouillon')
                                        <span class="badge badge-secondary">Brouillon</span>
                                        @break
                                    @case('valide')
                                        <span class="badge badge-success">
                                            <i class="fas fa-check"></i> Valide
                                        </span>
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
                            </p>
                            
                            <h6 class="text-primary">Date de paiement</h6>
                            <p>{{ $recu->date_paiement->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Montant</h6>
                            <p class="h4 text-success">{{ $recu->formatted_montant }}</p>
                            
                            <h6 class="text-primary">Mode de paiement</h6>
                            <p>
                                <span class="badge badge-light text-dark">
                                    {{ ucfirst($recu->mode_paiement) }}
                                </span>
                            </p>
                            
                            <h6 class="text-primary">Référence paiement</h6>
                            <p>{{ $recu->reference_paiement ?? 'N/A' }}</p>
                            
                            @if($recu->periode)
                                <h6 class="text-primary">Période couverte</h6>
                                <p>{{ $recu->periode }}</p>
                            @endif
                        </div>
                    </div>
                    
                    @if($recu->description_paiement)
                        <hr>
                        <h6 class="text-primary">Description</h6>
                        <p>{{ $recu->description_paiement }}</p>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-lg-5">
            <!-- Carte de vérification -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Vérification</h6>
                </div>
                <div class="card-body text-center">
                    @if($recu->qr_code_path)
                        <img src="{{ Storage::url($recu->qr_code_path) }}" alt="QR Code de vérification" class="img-fluid mb-3" style="max-width: 150px;">
                        <p class="text-muted">
                            Scannez pour vérifier l'authenticité
                        </p>
                    @endif
                    
                    <p class="mb-2">
                        <strong>Hash de vérification :</strong>
                    </p>
                    <code class="small text-break">{{ $recu->hash_verification }}</code>
                    
                    <div class="mt-3">
                        <a href="{{ $recu->verification_url }}" class="btn btn-sm btn-outline-info" target="_blank">
                            <i class="fas fa-external-link-alt"></i> Vérifier en ligne
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Carte de partage -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Partage</h6>
                </div>
                <div class="card-body">
                    @if($recu->canBeShared())
                        <button class="btn btn-success w-100 mb-2 share-whatsapp" data-recu-id="{{ $recu->id }}">
                            <i class="fab fa-whatsapp"></i> Partager sur WhatsApp
                        </button>
                        
                        @if($recu->has_pdf && !$recu->envoye_par_email)
                            <button class="btn btn-info w-100 send-email" data-recu-id="{{ $recu->id }}">
                                <i class="fas fa-envelope"></i> Envoyer par email
                            </button>
                        @endif
                        
                        @if($recu->envoye_par_email)
                            <div class="alert alert-info small">
                                <i class="fas fa-check"></i> Envoyé par email le {{ $recu->date_envoi_email->format('d/m/Y') }}
                            </div>
                        @endif
                        
                        @if($recu->partage_whatsapp)
                            <div class="alert alert-success small">
                                <i class="fas fa-check"></i> Partagé sur WhatsApp le {{ $recu->date_partage_whatsapp->format('d/m/Y') }}
                            </div>
                        @endif
                    @else
                        <div class="alert alert-warning small">
                            <i class="fas fa-exclamation-triangle"></i> Ce reçu ne peut pas être partagé
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Informations émetteur et bénéficiaire -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Émetteur</h6>
                </div>
                <div class="card-body">
                    <h5>{{ $recu->emetteur_nom }}</h5>
                    <p class="text-muted">{{ $recu->emetteur_adresse }}</p>
                    <p><strong>Téléphone :</strong> {{ $recu->emetteur_telephone }}</p>
                    <p><strong>Email :</strong> {{ $recu->emetteur_email }}</p>
                    @if($recu->emetteur_ninea)
                        <p><strong>NINEA :</strong> {{ $recu->emetteur_ninea }}</p>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Bénéficiaire</h6>
                </div>
                <div class="card-body">
                    <h5>{{ $recu->beneficiaire_nom }}</h5>
                    <p class="text-muted">{{ $recu->beneficiaire_adresse }}</p>
                    <p><strong>Téléphone :</strong> {{ $recu->beneficiaire_telephone }}</p>
                    <p><strong>Email :</strong> {{ $recu->beneficiaire_email }}</p>
                    @if($recu->beneficiaire_cin)
                        <p><strong>CIN :</strong> {{ $recu->beneficiaire_cin }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Informations légales -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations légales et techniques</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Validation</h6>
                            @if($recu->date_validation)
                                <p><strong>Date de validation :</strong> {{ $recu->date_validation->format('d/m/Y H:i') }}</p>
                                <p><strong>Validé par :</strong> {{ $recu->validePar->name ?? 'Système' }}</p>
                            @else
                                <p><em>Non encore validé</em></p>
                            @endif
                            
                            @if($recu->notes_validation)
                                <p><strong>Notes de validation :</strong> {{ $recu->notes_validation }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Métadonnées</h6>
                            <p><strong>Créé le :</strong> {{ $recu->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Dernière modification :</strong> {{ $recu->updated_at->format('d/m/Y H:i') }}</p>
                            @if($recu->ip_creation)
                                <p><strong>IP de création :</strong> {{ $recu->ip_creation }}</p>
                            @endif
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="text-center">
                        <small class="text-muted">
                            Ce reçu est généré électroniquement et horodaté. Il constitue une preuve légale de paiement.
                            Les informations contenues dans ce document sont authentifiées par un hash cryptographique.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Détails supplémentaires -->
    @if($recu->details_supplementaires)
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Détails supplémentaires</h6>
                    </div>
                    <div class="card-body">
                        @foreach($recu->details_supplementaires as $key => $value)
                            <div class="row mb-2">
                                <div class="col-md-3"><strong>{{ ucfirst($key) }} :</strong></div>
                                <div class="col-md-9">{{ $value }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Partage WhatsApp
    $('.share-whatsapp').on('click', function() {
        const recuId = $(this).data('recu-id');
        
        $.ajax({
            url: `/client/recus/${recuId}/share-whatsapp`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    window.open(response.whatsapp_url, '_blank');
                    setTimeout(() => location.reload(), 2000);
                } else {
                    alert('Erreur : ' + response.message);
                }
            },
            error: function(xhr) {
                const error = xhr.responseJSON ? xhr.responseJSON.error : 'Erreur lors du partage';
                alert(error);
            }
        });
    });

    // Envoi email
    $('.send-email').on('click', function() {
        const recuId = $(this).data('recu-id');
        
        if (confirm('Envoyer ce reçu par email ?')) {
            $.ajax({
                url: `/client/recus/${recuId}/send-email`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        alert('Erreur : ' + response.message);
                    }
                },
                error: function(xhr) {
                    const error = xhr.responseJSON ? xhr.responseJSON.error : 'Erreur lors de l\'envoi';
                    alert(error);
                }
            });
        }
    });
});
</script>
@endpush
