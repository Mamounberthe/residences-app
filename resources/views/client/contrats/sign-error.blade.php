@extends('layouts.app')

@section('title', 'Erreur de Signature')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow o-hidden border-0 my-5">
                <div class="card-body p-0">
                    <div class="p-5">
                        <div class="text-center">
                            <div class="error-icon mb-4">
                                <i class="fas fa-exclamation-triangle fa-4x text-warning"></i>
                            </div>
                            <h4 class="text-dark mb-3">Impossible de signer ce contrat</h4>
                            <p class="mb-4">{{ $error }}</p>
                            
                            <div class="card bg-light mb-4">
                                <div class="card-body">
                                    <h6 class="card-title">Informations du contrat</h6>
                                    <p class="mb-1"><strong>Référence :</strong> {{ $contrat->reference }}</p>
                                    <p class="mb-1"><strong>Statut actuel :</strong> 
                                        @switch($contrat->status)
                                            @case('brouillon')
                                                <span class="badge badge-secondary">Brouillon</span>
                                                @break
                                            @case('en_attente_signature')
                                                <span class="badge badge-warning">En attente de signature</span>
                                                @break
                                            @case('signe')
                                                <span class="badge badge-success">Signé</span>
                                                @break
                                            @case('resilie')
                                                <span class="badge badge-danger">Résilié</span>
                                                @break
                                            @default
                                                <span class="badge badge-secondary">{{ $contrat->status }}</span>
                                        @endswitch
                                    </p>
                                    @if($contrat->date_signature_client)
                                        <p class="mb-0"><strong>Déjà signé le :</strong> {{ $contrat->date_signature_client->format('d/m/Y H:i') }}</p>
                                    @endif
                                </div>
                            </div>
                            
                            @if($contrat->status === 'signe' && $contrat->date_signature_client)
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle"></i>
                                    <strong>Contrat déjà signé !</strong><br>
                                    Vous avez déjà signé ce contrat le {{ $contrat->date_signature_client->format('d/m/Y à H:i') }}.
                                </div>
                            @endif
                            
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('client.contrats.show', $contrat) }}" class="btn btn-primary">
                                    <i class="fas fa-eye"></i> Voir le contrat
                                </a>
                                <a href="{{ route('client.contrats.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-list"></i> Mes contrats
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.error-icon {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}
</style>
@endsection
