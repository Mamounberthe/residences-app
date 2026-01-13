<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Recu extends Model
{
    use HasFactory;

    protected $fillable = [
        'paiement_id',
        'client_id',
        'contrat_id',
        'sejour_id',
        'reference',
        'type_recu',
        'montant',
        'devise',
        'date_paiement',
        'mode_paiement',
        'reference_paiement',
        'periode_debut',
        'periode_fin',
        'emetteur_nom',
        'emetteur_adresse',
        'emetteur_telephone',
        'emetteur_email',
        'emetteur_ninea',
        'beneficiaire_nom',
        'beneficiaire_adresse',
        'beneficiaire_telephone',
        'beneficiaire_email',
        'beneficiaire_cin',
        'description_paiement',
        'details_supplementaires',
        'chemin_pdf',
        'qr_code_path',
        'hash_verification',
        'url_verification',
        'status',
        'date_validation',
        'valide_par_user_id',
        'notes_validation',
        'envoye_par_email',
        'date_envoi_email',
        'partage_whatsapp',
        'date_partage_whatsapp',
        'notes_admin',
        'ip_creation',
        'user_agent_creation',
    ];

    protected $casts = [
        'date_paiement' => 'date',
        'periode_debut' => 'date',
        'periode_fin' => 'date',
        'date_validation' => 'datetime',
        'date_envoi_email' => 'datetime',
        'date_partage_whatsapp' => 'datetime',
        'montant' => 'decimal:2',
        'details_supplementaires' => 'array',
        'envoye_par_email' => 'boolean',
        'partage_whatsapp' => 'boolean',
    ];

    protected $attributes = [
        'devise' => 'FCFA',
        'status' => 'valide',
        'envoye_par_email' => false,
        'partage_whatsapp' => false,
    ];

    // Relations
    public function paiement(): BelongsTo
    {
        return $this->belongsTo(Paiement::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function contrat(): BelongsTo
    {
        return $this->belongsTo(Contrat::class);
    }

    public function sejour(): BelongsTo
    {
        return $this->belongsTo(Sejour::class);
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par_user_id');
    }

    // Scopes
    public function scopeValid(Builder $query): Builder
    {
        return $query->where('status', 'valide');
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'brouillon');
    }

    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', 'annule');
    }

    public function scopeRefunded(Builder $query): Builder
    {
        return $query->where('status', 'rembourse');
    }

    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('type_recu', $type);
    }

    public function scopeByClient(Builder $query, int $clientId): Builder
    {
        return $query->where('client_id', $clientId);
    }

    public function scopeByDateRange(Builder $query, $startDate, $endDate): Builder
    {
        return $query->whereBetween('date_paiement', [$startDate, $endDate]);
    }

    public function scopeSentByEmail(Builder $query): Builder
    {
        return $query->where('envoye_par_email', true);
    }

    public function scopeSharedByWhatsapp(Builder $query): Builder
    {
        return $query->where('partage_whatsapp', true);
    }

    // Attributs calculés
    public function getFormattedMontantAttribute(): string
    {
        return number_format($this->montant, 0, ',', ' ') . ' ' . $this->devise;
    }

    public function getVerificationUrlAttribute(): string
    {
        return route('recus.verify', $this->hash_verification);
    }

    public function getPeriodeAttribute(): ?string
    {
        if ($this->periode_debut && $this->periode_fin) {
            return 'Du ' . $this->periode_debut->format('d/m/Y') . ' au ' . $this->periode_fin->format('d/m/Y');
        }
        return null;
    }

    public function getIsValidAttribute(): bool
    {
        return $this->status === 'valide';
    }

    public function getIsDraftAttribute(): bool
    {
        return $this->status === 'brouillon';
    }

    public function getIsCancelledAttribute(): bool
    {
        return $this->status === 'annule';
    }

    public function getIsRefundedAttribute(): bool
    {
        return $this->status === 'rembourse';
    }

    public function getHasPdfAttribute(): bool
    {
        return !is_null($this->chemin_pdf);
    }

    public function getHasQrCodeAttribute(): bool
    {
        return !is_null($this->qr_code_path);
    }

    // Méthodes d'état
    public function markAsValid(): bool
    {
        return $this->update([
            'status' => 'valide',
            'date_validation' => now(),
            'valide_par_user_id' => auth()->id(),
        ]);
    }

    public function markAsDraft(): bool
    {
        return $this->update(['status' => 'brouillon']);
    }

    public function markAsCancelled(): bool
    {
        return $this->update(['status' => 'annule']);
    }

    public function markAsRefunded(): bool
    {
        return $this->update(['status' => 'rembourse']);
    }

    public function markAsSentByEmail(): bool
    {
        return $this->update([
            'envoye_par_email' => true,
            'date_envoi_email' => now(),
        ]);
    }

    public function markAsSharedByWhatsapp(): bool
    {
        return $this->update([
            'partage_whatsapp' => true,
            'date_partage_whatsapp' => now(),
        ]);
    }

    // Méthodes de validation
    public function canBeValidated(): bool
    {
        return $this->status === 'brouillon';
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['valide', 'brouillon']);
    }

    public function canBeRefunded(): bool
    {
        return $this->status === 'valide';
    }

    public function canBeShared(): bool
    {
        return $this->status === 'valide' && $this->has_pdf;
    }

    // Méthodes de génération
    public function generateReference(): string
    {
        $prefix = 'RC';
        $year = date('Y');
        $month = date('m');
        $random = strtoupper(Str::random(4));
        
        return "{$prefix}{$year}{$month}{$random}";
    }

    public function generateHashVerification(): string
    {
        $data = [
            'id' => $this->id,
            'reference' => $this->reference,
            'paiement_id' => $this->paiement_id,
            'client_id' => $this->client_id,
            'montant' => $this->montant,
            'date_paiement' => $this->date_paiement->format('Y-m-d'),
            'mode_paiement' => $this->mode_paiement,
        ];

        return hash('sha256', json_encode($data));
    }

    // Méthodes de recherche
    public static function search($term)
    {
        return static::where('reference', 'LIKE', "%{$term}%")
            ->orWhere('beneficiaire_nom', 'LIKE', "%{$term}%")
            ->orWhere('beneficiaire_email', 'LIKE', "%{$term}%")
            ->orWhere('beneficiaire_telephone', 'LIKE', "%{$term}%")
            ->orWhere('description_paiement', 'LIKE', "%{$term}%");
    }

    // Événements du modèle
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($recu) {
            if (empty($recu->reference)) {
                $recu->reference = $recu->generateReference();
            }
            if (empty($recu->hash_verification)) {
                $recu->hash_verification = $recu->generateHashVerification();
            }
            if (empty($recu->url_verification)) {
                $recu->url_verification = route('recus.verify', $recu->hash_verification);
            }
            
            // Enregistrer les métadonnées de création
            $recu->ip_creation = request()->ip();
            $recu->user_agent_creation = request()->userAgent();
        });

        static::updating(function ($recu) {
            // Regénérer le hash si les données critiques changent
            if ($recu->isDirty(['montant', 'date_paiement', 'mode_paiement', 'client_id', 'paiement_id'])) {
                $recu->hash_verification = $recu->generateHashVerification();
                $recu->url_verification = route('recus.verify', $recu->hash_verification);
            }
        });
    }
}
