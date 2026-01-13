@extends('layouts.app')

@section('title', 'Signature du Contrat - ' . $contrat->reference)

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('client.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item"><a href="{{ route('client.contrats.index') }}">Mes Contrats</a></li>
<li class="breadcrumb-item"><a href="{{ route('client.contrats.show', $contrat) }}">{{ $contrat->reference }}</a></li>
<li class="breadcrumb-item active">Signature</li>
@endsection

@section('page-title', 'Signature du Contrat')
@section('page-subtitle', 'Contrat ' . $contrat->reference)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Avertissement important -->
            <div class="alert alert-info" role="alert">
                <h5 class="alert-heading">
                    <i class="fas fa-info-circle"></i> Important avant de signer
                </h5>
                <p class="mb-3">
                    En signant électroniquement ce contrat, vous reconnaissez avoir lu, compris et accepté 
                    toutes les clauses et conditions mentionnées dans le document. Cette signature a la même 
                    valeur juridique qu'une signature manuscrite.
                </p>
                <hr>
                <p class="mb-0">
                    <strong>Référence du contrat :</strong> {{ $contrat->reference }}<br>
                    <strong>Date de signature :</strong> {{ now()->format('d/m/Y H:i') }}<br>
                    <strong>Adresse IP :</strong> {{ request()->ip() }}
                </p>
            </div>

            <!-- Résumé du contrat -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Résumé du contrat</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Référence :</strong> {{ $contrat->reference }}</p>
                            <p><strong>Type :</strong> {{ ucfirst(str_replace('_', ' ', $contrat->type_contrat)) }}</p>
                            <p><strong>Logement :</strong> {{ $contrat->logement->reference }}</p>
                            <p><strong>Résidence :</strong> {{ $contrat->logement->residence->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Période :</strong><br>
                                Du {{ $contrat->date_debut->format('d/m/Y') }}<br>
                                au {{ $contrat->date_fin->format('d/m/Y') }}</p>
                            <p><strong>Montant total :</strong> {{ $contrat->formatted_montant_total }}</p>
                            <p><strong>Caution :</strong> {{ $contrat->formatted_caution }}</p>
                        </div>
                    </div>
                    
                    @if($contrat->conditions_particulieres)
                        <hr>
                        <h6 class="text-primary">Conditions particulières</h6>
                        <p>{{ $contrat->conditions_particulieres }}</p>
                    @endif
                </div>
            </div>

            <!-- Formulaire de signature -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Signature électronique</h6>
                </div>
                <div class="card-body">
                    <form id="signatureForm">
                        @csrf
                        <input type="hidden" name="_method" value="POST">
                        
                        <!-- Canvas pour la signature -->
                        <div class="form-group">
                            <label for="signatureCanvas" class="font-weight-bold">
                                <i class="fas fa-signature"></i> Votre signature
                            </label>
                            <p class="text-muted mb-2">
                                Signez ci-dessous avec votre souris ou votre doigt (sur tactile)
                            </p>
                            <div class="border border-secondary rounded p-2 bg-light">
                                <canvas id="signatureCanvas" width="600" height="200" class="w-100 bg-white"></canvas>
                            </div>
                            <small class="text-muted">
                                <button type="button" id="clearSignature" class="btn btn-sm btn-link text-danger">
                                    <i class="fas fa-eraser"></i> Effacer la signature
                                </button>
                            </small>
                            <input type="hidden" id="signatureData" name="signature" required>
                        </div>

                        <!-- Confirmation de lecture -->
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="confirmRead" name="confirm_read" required>
                                <label class="custom-control-label" for="confirmRead">
                                    Je certifie avoir lu attentivement l'intégralité du contrat et en accepter toutes les clauses
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="acceptTerms" name="accept_terms" required>
                                <label class="custom-control-label" for="acceptTerms">
                                    J'accepte que cette signature électronique ait la même valeur juridique qu'une signature manuscrite
                                </label>
                            </div>
                        </div>

                        <!-- Informations du signataire -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="signerName" class="font-weight-bold">Nom complet</label>
                                    <input type="text" class="form-control" id="signerName" value="{{ auth()->user()->name }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="signerEmail" class="font-weight-bold">Email</label>
                                    <input type="email" class="form-control" id="signerEmail" value="{{ auth()->user()->email }}" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-success btn-lg" id="submitSignature">
                                <i class="fas fa-signature"></i> Signer le contrat
                            </button>
                            <a href="{{ route('client.contrats.show', $contrat) }}" class="btn btn-secondary btn-lg ml-2">
                                <i class="fas fa-arrow-left"></i> Retour au contrat
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Informations légales -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations légales</h6>
                </div>
                <div class="card-body">
                    <h6>Preuve de signature</h6>
                    <p class="text-muted">
                        Cette signature électronique est horodatée et enregistrée de manière sécurisée. 
                        Les éléments suivants sont conservés comme preuve :
                    </p>
                    <ul>
                        <li>Date et heure exactes de la signature</li>
                        <li>Adresse IP de connexion ({{ request()->ip() }})</li>
                        <li>Empreinte numérique du navigateur</li>
                        <li>Hash de vérification du contrat</li>
                        <li>Image de la signature</li>
                    </ul>
                    
                    <h6 class="mt-3">Droit de rétractation</h6>
                    <p class="text-muted">
                        Conformément à la législation en vigueur, vous disposez d'un délai de rétractation 
                        pour les contrats conclus à distance. Contactez-nous pour plus d'informations.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
$(document).ready(function() {
    const canvas = document.getElementById('signatureCanvas');
    const signaturePad = new SignaturePad(canvas, {
        backgroundColor: 'rgb(255, 255, 255)',
        penColor: 'rgb(0, 0, 0)'
    });

    // Redimensionner le canvas pour la haute densité d'écran
    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        signaturePad.clear();
    }

    window.addEventListener("resize", resizeCanvas);
    resizeCanvas();

    // Effacer la signature
    document.getElementById('clearSignature').addEventListener('click', function() {
        signaturePad.clear();
        document.getElementById('signatureData').value = '';
    });

    // Soumission du formulaire
    document.getElementById('signatureForm').addEventListener('submit', function(e) {
        e.preventDefault();

        // Vérifier si la signature est présente
        if (signaturePad.isEmpty()) {
            alert('Veuillez apposer votre signature avant de continuer.');
            return;
        }

        // Vérifier les cases à cocher
        if (!document.getElementById('confirmRead').checked || !document.getElementById('acceptTerms').checked) {
            alert('Veuillez accepter toutes les conditions avant de signer.');
            return;
        }

        // Récupérer les données de signature
        const signatureData = signaturePad.toDataURL();
        document.getElementById('signatureData').value = signatureData;

        // Désactiver le bouton et montrer le chargement
        const submitBtn = document.getElementById('submitSignature');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signature en cours...';

        // Soumettre en AJAX
        $.ajax({
            url: '{{ route("client.contrats.sign.submit", $contrat) }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    // Rediriger vers la page du contrat
                    window.location.href = response.redirect_url;
                } else {
                    alert('Erreur lors de la signature : ' + response.message);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            },
            error: function(xhr) {
                let errorMessage = 'Erreur lors de la signature.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                alert(errorMessage);
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    });
});
</script>
@endpush
