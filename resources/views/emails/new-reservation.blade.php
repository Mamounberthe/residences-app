<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Demande de Réservation</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #1a56db 0%, #1e40af 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: white;
            padding: 30px;
            border: 1px solid #e5e7eb;
            border-top: none;
        }
        .footer {
            background: #f9fafb;
            padding: 20px;
            text-align: center;
            border: 1px solid #e5e7eb;
            border-top: none;
            border-radius: 0 0 10px 10px;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            background: #fef3c7;
            color: #92400e;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }
        .info-item {
            padding: 15px;
            background: #f9fafb;
            border-radius: 8px;
        }
        .info-item strong {
            color: #1a56db;
            display: block;
            margin-bottom: 5px;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #1a56db;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 10px 5px;
        }
        .btn-secondary {
            background: #6b7280;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">GestResa</div>
        <h1>Nouvelle Demande de Réservation</h1>
        <p>Une nouvelle demande de réservation a été soumise sur votre plateforme</p>
    </div>

    <div class="content">
        <h2>Détails de la Demande</h2>
        
        <div class="info-grid">
            <div class="info-item">
                <strong>Numéro de demande</strong>
                #RES-{{ str_pad($sejour->id, 6, '0', STR_PAD_LEFT) }}
            </div>
            <div class="info-item">
                <strong>Statut</strong>
                <span class="badge">En attente de validation</span>
            </div>
            <div class="info-item">
                <strong>Logement</strong>
                {{ $logement->reference }}
            </div>
            <div class="info-item">
                <strong>Type</strong>
                {{ $logement->type ?? 'Logement meublé' }}
            </div>
            <div class="info-item">
                <strong>Date d'arrivée</strong>
                {{ $sejour->date_entree->format('d/m/Y') }}
            </div>
            <div class="info-item">
                <strong>Date de départ</strong>
                {{ $sejour->date_sortie_prevue->format('d/m/Y') }}
            </div>
            <div class="info-item">
                <strong>Nombre de personnes</strong>
                {{ $sejour->nombre_personnes }} personne(s)
            </div>
            <div class="info-item">
                <strong>Durée</strong>
                {{ $sejour->date_entree->diffInDays($sejour->date_sortie_prevue) }} nuits
            </div>
        </div>

        <h3>Informations du Client</h3>
        <div class="info-grid">
            <div class="info-item">
                <strong>Nom complet</strong>
                {{ $client->nom_complet }}
            </div>
            <div class="info-item">
                <strong>Email</strong>
                {{ $client->email }}
            </div>
            <div class="info-item">
                <strong>Téléphone</strong>
                {{ $client->telephone }}
            </div>
            <div class="info-item">
                <strong>Date de la demande</strong>
                {{ $sejour->created_at->format('d/m/Y H:i') }}
            </div>
        </div>

        @if($sejour->notes)
            <h3>Message du Client</h3>
            <div style="background: #f9fafb; padding: 15px; border-radius: 8px; border-left: 4px solid #1a56db;">
                {{ $sejour->notes }}
            </div>
        @endif

        <h3>Informations sur le Logement</h3>
        <div class="info-grid">
            <div class="info-item">
                <strong>Référence</strong>
                {{ $logement->reference }}
            </div>
            <div class="info-item">
                <strong>Surface</strong>
                {{ $logement->surface }} m²
            </div>
            <div class="info-item">
                <strong>Nombre de pièces</strong>
                {{ $logement->nombre_pieces }} pièces
            </div>
            <div class="info-item">
                <strong>Loyer mensuel</strong>
                {{ number_format($logement->prix_mois, 0, ',', ' ') }} FCFA
            </div>
        </div>

        @if($residence)
            <h3>Résidence</h3>
            <div class="info-grid">
                <div class="info-item">
                    <strong>Nom</strong>
                    {{ $residence->name }}
                </div>
                <div class="info-item">
                    <strong>Adresse</strong>
                    {{ $residence->adresse }}
                </div>
                <div class="info-item">
                    <strong>Ville</strong>
                    {{ $residence->ville }}
                </div>
                <div class="info-item">
                    <strong>Pays</strong>
                    {{ $residence->pays }}
                </div>
            </div>
        @endif

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('admin.reservations.index') }}" class="btn">
                Voir la demande dans l'admin
            </a>
            <a href="tel:{{ $client->telephone }}" class="btn btn-secondary">
                Contacter le client
            </a>
        </div>
    </div>

    <div class="footer">
        <p><strong>GestResa</strong> - Plateforme de Gestion de Résidences Meublées</p>
        <p style="font-size: 12px; color: #6b7280;">
            Cet email a été envoyé automatiquement. Ne répondez pas à cet email.
        </p>
        <p style="font-size: 12px; color: #6b7280;">
            Si vous n'êtes pas concerné par cette demande, veuillez contacter l'administrateur système.
        </p>
    </div>
</body>
</html>
