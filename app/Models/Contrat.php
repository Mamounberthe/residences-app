<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Contrat extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'client_id',
        'logement_id',
        'reference',
        'type_contrat',
        'date_debut',
        'date_fin',
        'montant_total',
        'caution',
        'mode_paiement',
        'clauses_specifiques',
        'conditions_particulieres',
        'status',
        'date_signature_client',
        'date_signature_proprietaire',
        'signature_client',
        'signature_proprietaire',
        'chemin_pdf',
        'qr_code_path',
        'hash_verification',
        'notes_admin',
        'envoye_par_email',
        'date_envoi',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'date_signature_client' => 'datetime',
        'date_signature_proprietaire' => 'datetime',
        'date_envoi' => 'datetime',
        'montant_total' => 'decimal:2',
        'caution' => 'decimal:2',
        'clauses_specifiques' => 'array',
        'envoye_par_email' => 'boolean',
    ];

    protected $attributes = [
        'status' => 'brouillon',
        'envoye_par_email' => false,
    ];

    // Relations
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function logement(): BelongsTo
    {
        return $this->belongsTo(Logement::class);
    }

    // Scopes
    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'brouillon');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'en_attente_signature');
    }

    public function scopeSigned(Builder $query): Builder
    {
        return $query->where('status', 'signe');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'signe')
            ->where('date_debut', '<=', now())
            ->where('date_fin', '>=', now());
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('date_fin', '<', now());
    }

    // Attributs calculés
    public function getDureeJoursAttribute(): int
    {
        return $this->date_debut->diffInDays($this->date_fin);
    }

    public function getDureeMoisAttribute(): float
    {
        return $this->date_debut->diffInMonths($this->date_fin) + 
               ($this->date_debut->diffInDays($this->date_fin) % 30) / 30;
    }

    public function getLoyerJournalierAttribute(): float
    {
        return $this->duree_jours > 0 ? $this->montant_total / $this->duree_jours : 0;
    }

    public function getIsFullySignedAttribute(): bool
    {
        return !is_null($this->date_signature_client) && !is_null($this->date_signature_proprietaire);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->date_fin->isPast();
    }

    public function getIsPendingSignatureAttribute(): bool
    {
        return $this->status === 'en_attente_signature' && !$this->is_fully_signed;
    }

    public function getFormattedMontantTotalAttribute(): string
    {
        return number_format($this->montant_total, 0, ',', ' ') . ' FCFA';
    }

    public function getFormattedCautionAttribute(): string
    {
        return number_format($this->caution, 0, ',', ' ') . ' FCFA';
    }

    public function getVerificationUrlAttribute(): string
    {
        return route('contrats.verify', $this->hash_verification);
    }

    // Méthodes d'état
    public function markAsDraft(): bool
    {
        return $this->update(['status' => 'brouillon']);
    }

    public function markAsPendingSignature(): bool
    {
        return $this->update(['status' => 'en_attente_signature']);
    }

    public function signByClient(?string $signature = null): bool
    {
        return $this->update([
            'status' => 'en_attente_signature',
            'date_signature_client' => now(),
            'signature_client' => $signature,
        ]);
    }

    public function signByProprietaire(?string $signature = null): bool
    {
        $isFullySigned = !is_null($this->date_signature_client);
        
        return $this->update([
            'status' => $isFullySigned ? 'signe' : 'en_attente_signature',
            'date_signature_proprietaire' => now(),
            'signature_proprietaire' => $signature,
        ]);
    }

    public function markAsSigned(): bool
    {
        return $this->update(['status' => 'signe']);
    }

    public function markAsResilie(): bool
    {
        return $this->update(['status' => 'resilie']);
    }

    public function markAsExpired(): bool
    {
        return $this->update(['status' => 'expire']);
    }

    // Méthodes de validation
    public function canBeSigned(): bool
    {
        return in_array($this->status, ['brouillon', 'en_attente_signature']);
    }

    public function canBeResilie(): bool
    {
        return $this->status === 'signe' && !$this->is_expired;
    }

    public function isValid(): bool
    {
        return $this->status === 'signe' && !$this->is_expired;
    }

    // Méthodes de génération
    public function generateReference(): string
    {
        $prefix = 'CT';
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
            'client_id' => $this->client_id,
            'logement_id' => $this->logement_id,
            'date_debut' => $this->date_debut->format('Y-m-d'),
            'date_fin' => $this->date_fin->format('Y-m-d'),
            'montant_total' => $this->montant_total,
        ];

        return hash('sha256', json_encode($data));
    }

    // Méthodes de notification
    public function markAsSentByEmail(): bool
    {
        return $this->update([
            'envoye_par_email' => true,
            'date_envoi' => now(),
        ]);
    }

    // Événements du modèle
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($contrat) {
            if (empty($contrat->reference)) {
                $contrat->reference = $contrat->generateReference();
            }
            if (empty($contrat->hash_verification)) {
                $contrat->hash_verification = $contrat->generateHashVerification();
            }
        });

        static::updating(function ($contrat) {
            // Regénérer le hash si les données critiques changent
            if ($contrat->isDirty(['date_debut', 'date_fin', 'montant_total', 'client_id', 'logement_id'])) {
                $contrat->hash_verification = $contrat->generateHashVerification();
            }
        });
    }
}
