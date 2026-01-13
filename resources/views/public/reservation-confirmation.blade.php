@extends('layouts.app')

@section('title', 'Confirmation de Réservation - GestResa')

@section('content')
<!-- Header de confirmation -->
<section class="py-5 bg-success text-white">
    <div class="container text-center">
        <div class="mb-4">
            <i class="fas fa-check-circle fa-4x"></i>
        </div>
        <h1 class="display-5 fw-bold mb-3">Demande de Réservation Envoyée !</h1>
        <p class="lead">
            Votre demande de réservation a été soumise avec succès. 
            Nous vous contacterons dans les plus brefs délais.
        </p>
    </div>
</section>

<!-- Détails de la réservation -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Carte de confirmation -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-check me-2"></i>
                            Détails de votre Demande
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Numéro de demande</h6>
                                <p class="fw-bold fs-5">#RES-{{ str_pad($sejour->id, 6, '0', STR_PAD_LEFT) }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Statut</h6>
                                <span class="badge bg-warning text-dark">En attente de validation</span>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Logement</h6>
                                <p class="fw-bold">{{ $sejour->logement->reference }}</p>
                                <p class="text-muted small">
                                    {{ $sejour->logement->residence->name ?? 'Résidence' }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Type</h6>
                                <p>{{ $sejour->logement->type ?? 'Logement meublé' }}</p>
                                <p class="text-muted small">
                                    {{ $sejour->logement->surface }} m² • {{ $sejour->logement->nombre_pieces }} pièces
                                </p>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Date d'arrivée</h6>
                                <p class="fw-bold">
                                    <i class="fas fa-calendar me-2"></i>
                                    {{ $sejour->date_entree->format('d/m/Y') }}
                                </p>
                                <p class="text-muted small">
                                    {{ $sejour->date_entree->format('l') }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Date de départ</h6>
                                <p class="fw-bold">
                                    <i class="fas fa-calendar me-2"></i>
                                    {{ $sejour->date_sortie_prevue->format('d/m/Y') }}
                                </p>
                                <p class="text-muted small">
                                    {{ $sejour->date_sortie_prevue->format('l') }}
                                </p>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Nombre de personnes</h6>
                                <p class="fw-bold">
                                    <i class="fas fa-users me-2"></i>
                                    {{ $sejour->nombre_personnes }} personne(s)
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Durée du séjour</h6>
                                <p class="fw-bold">
                                    <i class="fas fa-clock me-2"></i>
                                    {{ $sejour->date_entree->diffInDays($sejour->date_sortie_prevue) }} nuits
                                </p>
                            </div>
                        </div>

                        @if($sejour->notes)
                            <hr>
                            <div class="row">
                                <div class="col-12">
                                    <h6 class="text-muted mb-2">Votre message</h6>
                                    <p class="bg-light p-3 rounded">{{ $sejour->notes }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Informations du locataire -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user me-2"></i>
                            Vos Informations
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Nom:</strong> {{ $sejour->client->nom }}</p>
                                <p class="mb-1"><strong>Prénom:</strong> {{ $sejour->client->prenom }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Email:</strong> {{ $sejour->client->email }}</p>
                                <p class="mb-1"><strong>Téléphone:</strong> {{ $sejour->client->telephone }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Coût estimé -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-calculator me-2"></i>
                            Coût Estimé
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-6">
                                <p class="mb-1">Loyer mensuel</p>
                            </div>
                            <div class="col-6 text-end">
                                <p class="mb-1 fw-bold">{{ number_format($sejour->logement->prix_mois, 0, ',', ' ') }} FCFA</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <p class="mb-1">Nombre de mois</p>
                            </div>
                            <div class="col-6 text-end">
                                <p class="mb-1 fw-bold">{{ ceil($sejour->date_entree->diffInDays($sejour->date_sortie_prevue) / 30) }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <p class="mb-1">Dépôt de garantie (1 mois)</p>
                            </div>
                            <div class="col-6 text-end">
                                <p class="mb-1 fw-bold">{{ number_format($sejour->logement->prix_mois, 0, ',', ' ') }} FCFA</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-6">
                                <h6>Total estimé</h6>
                            </div>
                            <div class="col-6 text-end">
                                <h5 class="text-primary fw-bold">
                                    {{ number_format($sejour->logement->prix_mois * ceil($sejour->date_entree->diffInDays($sejour->date_sortie_prevue) / 30) + $sejour->logement->prix_mois, 0, ',', ' ') }} FCFA
                                </h5>
                            </div>
                        </div>
                        <p class="text-muted small mt-2">
                            <i class="fas fa-info-circle me-1"></i>
                            Les coûts exacts seront confirmés lors de la validation de votre réservation
                        </p>
                    </div>
                </div>

                <!-- Prochaines étapes -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-tasks me-2"></i>
                            Prochaines Étapes
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <span class="fw-bold">1</span>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Validation</h6>
                                        <p class="text-muted small mb-0">
                                            Nous étudions votre demande et vous répondons dans les 24h
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <span class="fw-bold">2</span>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Confirmation</h6>
                                        <p class="text-muted small mb-0">
                                            Signature du contrat et paiement du premier loyer
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <span class="fw-bold">3</span>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Remise des clés</h6>
                                        <p class="text-muted small mb-0">
                                            État des lieux et remise des clés le jour J
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <span class="fw-bold">4</span>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Installation</h6>
                                        <p class="text-muted small mb-0">
                                            Profitez de votre nouveau logement meublé
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-flex gap-3">
                    <a href="{{ route('public.catalogue') }}" class="btn btn-outline-primary flex-fill">
                        <i class="fas fa-search me-2"></i>
                        Continuer mes recherches
                    </a>
                    <button class="btn btn-primary" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>
                        Imprimer
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact support -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h4 class="mb-3">Questions ?</h4>
                <p class="text-muted mb-4">
                    Notre équipe est à votre disposition pour répondre à toutes vos questions
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="tel:{{ config('app.phone', '+221338000000') }}" class="btn btn-outline-primary">
                        <i class="fas fa-phone me-2"></i>
                        Appeler
                    </a>
                    <a href="mailto:{{ config('app.contact_email', 'contact@gestresa.com') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-envelope me-2"></i>
                        Envoyer un email
                    </a>
                    <button class="btn btn-outline-success" onclick="openWhatsApp()">
                        <i class="fab fa-whatsapp me-2"></i>
                        WhatsApp
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.badge {
    font-size: 0.875em;
}

@media print {
    .btn, .bg-light {
        display: none !important;
    }
    
    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
}
</style>

<script>
function openWhatsApp() {
    const message = encodeURIComponent(`Bonjour, je fais suite à ma demande de réservation #RES-{{ str_pad($sejour->id, 6, '0', STR_PAD_LEFT) }}`);
    window.open(`https://wa.me/{{ config('app.whatsapp_number', '221770000000') }}?text=${message}`, '_blank');
}

// Partager la confirmation
function shareConfirmation() {
    if (navigator.share) {
        navigator.share({
            title: 'Confirmation de réservation - GestResa',
            text: `Ma demande de réservation #RES-{{ str_pad($sejour->id, 6, '0', STR_PAD_LEFT) }} a été envoyée avec succès !`,
            url: window.location.href
        });
    } else {
        // Fallback
        const dummy = document.createElement('input');
        document.body.appendChild(dummy);
        dummy.value = window.location.href;
        dummy.select();
        document.execCommand('copy');
        document.body.removeChild(dummy);
        alert('Lien de confirmation copié dans le presse-papiers !');
    }
}
</script>
@endsection
