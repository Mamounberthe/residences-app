<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class NotificationSystem extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_id',
        'titre',
        'message',
        'description',
        'type',
        'categorie',
        'priorite',
        'action_text',
        'action_url',
        'action_data',
        'lu',
        'date_lecture',
        'archive',
        'date_archive',
        'icone',
        'couleur',
        'metadonnees',
        'envoye_email',
        'date_envoi_email',
        'envoye_sms',
        'date_envoi_sms',
        'envoye_push',
        'date_envoi_push',
        'envoye_whatsapp',
        'date_envoi_whatsapp',
        'date_programmee',
        'programme',
        'reference_type',
        'reference_id',
    ];

    protected $casts = [
        'date_lecture' => 'datetime',
        'date_archive' => 'datetime',
        'date_envoi_email' => 'datetime',
        'date_envoi_sms' => 'datetime',
        'date_envoi_push' => 'datetime',
        'date_envoi_whatsapp' => 'datetime',
        'date_programmee' => 'datetime',
        'action_data' => 'array',
        'metadonnees' => 'array',
        'lu' => 'boolean',
        'archive' => 'boolean',
        'envoye_email' => 'boolean',
        'envoye_sms' => 'boolean',
        'envoye_push' => 'boolean',
        'envoye_whatsapp' => 'boolean',
        'programme' => 'boolean',
    ];

    protected $attributes = [
        'priorite' => 'medium',
        'lu' => false,
        'archive' => false,
        'envoye_email' => false,
        'envoye_sms' => false,
        'envoye_push' => false,
        'envoye_whatsapp' => false,
        'programme' => false,
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function notifiable(): MorphTo
    {
        return $this->morphTo();
    }

    // Scopes
    public function scopeNonLues(Builder $query): Builder
    {
        return $query->where('lu', false);
    }

    public function scopeLues(Builder $query): Builder
    {
        return $query->where('lu', true);
    }

    public function scopeNonArchivees(Builder $query): Builder
    {
        return $query->where('archive', false);
    }

    public function scopeArchivees(Builder $query): Builder
    {
        return $query->where('archive', true);
    }

    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeByPriorite(Builder $query, string $priorite): Builder
    {
        return $query->where('priorite', $priorite);
    }

    public function scopeByUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByClient(Builder $query, int $clientId): Builder
    {
        return $query->where('client_id', $clientId);
    }

    public function scopeRecentes(Builder $query): Builder
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function scopeParPriorite(Builder $query): Builder
    {
        $ordrePriorite = ['urgent' => 1, 'high' => 2, 'medium' => 3, 'low' => 4];
        return $query->orderByRaw("FIELD(priorite, 'urgent', 'high', 'medium', 'low')");
    }

    // Attributs calculés
    public function getIsLueAttribute(): bool
    {
        return $this->lu;
    }

    public function getIsArchiveeAttribute(): bool
    {
        return $this->archive;
    }

    public function getIsUrgenteAttribute(): bool
    {
        return $this->priorite === 'urgent';
    }

    public function getIsHautePrioriteAttribute(): bool
    {
        return in_array($this->priorite, ['urgent', 'high']);
    }

    public function getTempsEcouleAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    public function getFormattedDateCreationAttribute(): string
    {
        return $this->created_at->format('d/m/Y H:i');
    }

    public function getCouleurBadgeAttribute(): string
    {
        return match($this->type) {
            'success' => 'success',
            'warning' => 'warning',
            'error' => 'danger',
            'info' => 'info',
            'contrat' => 'primary',
            'paiement' => 'success',
            'incident' => 'warning',
            'systeme' => 'secondary',
            default => 'secondary'
        };
    }

    public function getIconeTypeAttribute(): string
    {
        return match($this->type) {
            'success' => 'fas fa-check-circle',
            'warning' => 'fas fa-exclamation-triangle',
            'error' => 'fas fa-times-circle',
            'info' => 'fas fa-info-circle',
            'contrat' => 'fas fa-file-contract',
            'paiement' => 'fas fa-money-bill-wave',
            'incident' => 'fas fa-exclamation-circle',
            'systeme' => 'fas fa-cog',
            default => 'fas fa-bell'
        };
    }

    // Méthodes d'état
    public function marquerCommeLue(): bool
    {
        return $this->update([
            'lu' => true,
            'date_lecture' => now(),
        ]);
    }

    public function marquerCommeNonLue(): bool
    {
        return $this->update([
            'lu' => false,
            'date_lecture' => null,
        ]);
    }

    public function archiver(): bool
    {
        return $this->update([
            'archive' => true,
            'date_archive' => now(),
        ]);
    }

    public function desarchiver(): bool
    {
        return $this->update([
            'archive' => false,
            'date_archive' => null,
        ]);
    }

    public function marquerEnvoyeeEmail(): bool
    {
        return $this->update([
            'envoye_email' => true,
            'date_envoi_email' => now(),
        ]);
    }

    public function marquerEnvoyeeSms(): bool
    {
        return $this->update([
            'envoye_sms' => true,
            'date_envoi_sms' => now(),
        ]);
    }

    public function marquerEnvoyeePush(): bool
    {
        return $this->update([
            'envoye_push' => true,
            'date_envoi_push' => now(),
        ]);
    }

    public function marquerEnvoyeeWhatsapp(): bool
    {
        return $this->update([
            'envoye_whatsapp' => true,
            'date_envoi_whatsapp' => now(),
        ]);
    }

    // Méthodes statiques de création
    public static function creerPourUser($userId, array $donnees)
    {
        return static::create(array_merge($donnees, ['user_id' => $userId]));
    }

    public static function creerPourClient($clientId, array $donnees)
    {
        return static::create(array_merge($donnees, ['client_id' => $clientId]));
    }

    // Notifications prédéfinies
    public static function contratSigne($userId, $contrat)
    {
        return static::creerPourUser($userId, [
            'titre' => 'Contrat signé',
            'message' => "Le contrat {$contrat->reference} a été signé avec succès",
            'description' => 'Les deux parties ont signé le contrat. Vous pouvez maintenant le télécharger.',
            'type' => 'success',
            'categorie' => 'contrat',
            'priorite' => 'high',
            'action_text' => 'Voir le contrat',
            'action_url' => route('admin.contrats.show', $contrat),
            'icone' => 'fas fa-file-contract',
            'couleur' => 'success',
            'reference_type' => 'App\Models\Contrat',
            'reference_id' => $contrat->id,
        ]);
    }

    public static function paiementRecu($userId, $paiement)
    {
        return static::creerPourUser($userId, [
            'titre' => 'Nouveau paiement reçu',
            'message' => "Un paiement de {$paiement->formatted_montant} a été reçu",
            'description' => "Paiement pour le séjour à {$paiement->sejour->logement->reference}",
            'type' => 'success',
            'categorie' => 'paiement',
            'priorite' => 'medium',
            'action_text' => 'Voir le paiement',
            'action_url' => route('admin.paiements.show', $paiement),
            'icone' => 'fas fa-money-bill-wave',
            'couleur' => 'success',
            'reference_type' => 'App\Models\Paiement',
            'reference_id' => $paiement->id,
        ]);
    }

    public static function incidentSignale($userId, $incident)
    {
        return static::creerPourUser($userId, [
            'titre' => 'Nouvel incident signalé',
            'message' => "Un incident a été signalé : {$incident->titre}",
            'description' => $incident->description,
            'type' => 'warning',
            'categorie' => 'incident',
            'priorite' => 'high',
            'action_text' => 'Voir l\'incident',
            'action_url' => route('admin.incidents.show', $incident),
            'icone' => 'fas fa-exclamation-triangle',
            'couleur' => 'warning',
            'reference_type' => 'App\Models\Incident',
            'reference_id' => $incident->id,
        ]);
    }

    public static function contratExpirant($userId, $contrat)
    {
        $joursRestants = now()->diffInDays($contrat->date_fin);
        $urgence = $joursRestants <= 7 ? 'urgent' : 'high';
        
        return static::creerPourUser($userId, [
            'titre' => 'Contrat expirant',
            'message' => "Le contrat {$contrat->reference} expire dans {$joursRestants} jours",
            'description' => 'Pensez à renouveler ou à préparer le départ du client.',
            'type' => 'warning',
            'categorie' => 'contrat',
            'priorite' => $urgence,
            'action_text' => 'Voir le contrat',
            'action_url' => route('admin.contrats.show', $contrat),
            'icone' => 'fas fa-calendar-alt',
            'couleur' => 'warning',
            'reference_type' => 'App\Models\Contrat',
            'reference_id' => $contrat->id,
        ]);
    }

    // Notifications pour les clients
    public static function contratClientSigne($clientId, $contrat)
    {
        return static::creerPourClient($clientId, [
            'titre' => 'Votre contrat est prêt',
            'message' => "Votre contrat {$contrat->reference} est prêt pour signature",
            'description' => 'Veuillez signer électroniquement votre contrat pour finaliser votre réservation.',
            'type' => 'info',
            'categorie' => 'client',
            'priorite' => 'high',
            'action_text' => 'Signer le contrat',
            'action_url' => route('client.contrats.sign', $contrat->hash_verification),
            'icone' => 'fas fa-signature',
            'couleur' => 'primary',
            'reference_type' => 'App\Models\Contrat',
            'reference_id' => $contrat->id,
        ]);
    }

    public static function recuGenere($clientId, $recu)
    {
        return static::creerPourClient($clientId, [
            'titre' => 'Nouveau reçu disponible',
            'message' => "Votre reçu {$recu->reference} est disponible",
            'description' => "Reçu de {$recu->formatted_montant} pour votre paiement.",
            'type' => 'success',
            'categorie' => 'client',
            'priorite' => 'medium',
            'action_text' => 'Voir le reçu',
            'action_url' => route('client.recus.show', $recu),
            'icone' => 'fas fa-receipt',
            'couleur' => 'success',
            'reference_type' => 'App\Models\Recu',
            'reference_id' => $recu->id,
        ]);
    }

    // Méthodes de recherche
    public static function rechercher($terme, $userId = null, $clientId = null)
    {
        $query = static::where(function ($q) use ($terme) {
            $q->where('titre', 'LIKE', "%{$terme}%")
              ->orWhere('message', 'LIKE', "%{$terme}%")
              ->orWhere('description', 'LIKE', "%{$terme}%");
        });

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($clientId) {
            $query->where('client_id', $clientId);
        }

        return $query->recentes();
    }

    // Événements du modèle
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($notification) {
            // Définir l'icône et la couleur par défaut si non spécifiées
            if (empty($notification->icone)) {
                $notification->icone = $notification->icone_type;
            }
            if (empty($notification->couleur)) {
                $notification->couleur = $notification->couleur_badge;
            }
        });
    }
}
