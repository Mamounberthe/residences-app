<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Sejour extends Model
{
    use HasFactory;

    protected $fillable = [
        'logement_id',
        'client_id',
        'date_entree',
        'date_sortie_prevue',
        'date_sortie_effective',
        'status',
        'observations',
        'montant_total',
        'montant_verse',
        'montant_restant',
        'caution_versee',
        'caution_rendue',
        'type_sejour',
        'nombre_personnes',
        'reference_contrat',
        'modalite_paiement',
        'date_signature_contrat'
    ];

    protected $casts = [
        'date_entree' => 'date',
        'date_sortie_prevue' => 'date',
        'date_sortie_effective' => 'date',
        'date_signature_contrat' => 'date',
        'montant_total' => 'decimal:2',
        'montant_verse' => 'decimal:2',
        'montant_restant' => 'decimal:2',
        'caution_versee' => 'decimal:2',
        'caution_rendue' => 'decimal:2',
        'nombre_personnes' => 'integer',
    ];

    protected $attributes = [
        'status' => 'confirmé',
        'montant_total' => 0.00,
        'montant_verse' => 0.00,
        'montant_restant' => 0.00,
        'caution_versee' => 0.00,
        'caution_rendue' => 0.00,
        'nombre_personnes' => 1,
        'type_sejour' => 'location',
    ];

    // Relations
    public function logement(): BelongsTo
    {
        return $this->belongsTo(Logement::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }

    // Scopes
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'actif');
    }

    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->where('status', 'confirmé');
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', 'terminé');
    }

    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', 'annulé');
    }

    // Accessors pour compatibilité avec la vue
    public function getCheckInAttribute()
    {
        return $this->date_entree;
    }

    public function getCheckOutAttribute()
    {
        return $this->date_sortie_prevue;
    }

    public function getUnitAttribute()
    {
        return $this->logement;
    }

    // Accessors pour calculer les nuits
    public function getNightsCountAttribute(): int
    {
        if (!$this->date_entree || !$this->date_sortie_prevue) {
            return 0;
        }
        return $this->date_entree->diffInDays($this->date_sortie_prevue);
    }

    public function getNightsRemainingAttribute(): int
    {
        if (!$this->date_sortie_prevue) {
            return 0;
        }
        return now()->diffInDays($this->date_sortie_prevue, false);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('date_entree', '>', now())
                     ->where('status', 'confirmé');
    }

    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('date_entree', '<=', now())
                     ->where(function ($q) {
                         $q->whereNull('date_sortie_effective')
                           ->orWhere('date_sortie_effective', '>=', now());
                     })
                     ->where('status', 'actif');
    }

    public function scopeEndingSoon(Builder $query, int $days = 7): Builder
    {
        return $query->whereBetween('date_sortie_prevue', [now(), now()->addDays($days)])
                     ->where('status', 'actif');
    }

    public function scopeByLogement(Builder $query, int $logementId): Builder
    {
        return $query->where('logement_id', $logementId);
    }

    public function scopeByClient(Builder $query, int $clientId): Builder
    {
        return $query->where('client_id', $clientId);
    }

    public function scopeWithPendingPayments(Builder $query): Builder
    {
        return $query->where('montant_restant', '>', 0);
    }

    public function scopeWithUnreturnedDeposit(Builder $query): Builder
    {
        return $query->where('caution_versee', '>', 0)
                     ->where('caution_rendue', 0);
    }

    // Attributs calculés
    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'actif';
    }

    public function getIsConfirmedAttribute(): bool
    {
        return $this->status === 'confirmé';
    }

    public function getIsCompletedAttribute(): bool
    {
        return $this->status === 'terminé';
    }

    public function getIsCancelledAttribute(): bool
    {
        return $this->status === 'annulé';
    }

    public function getIsUpcomingAttribute(): bool
    {
        return $this->date_entree > now() && $this->is_confirmed;
    }

    public function getIsCurrentAttribute(): bool
    {
        return $this->date_entree <= now() &&
               (!$this->date_sortie_effective || $this->date_sortie_effective >= now()) &&
               $this->is_active;
    }

    public function getDaysRemainingAttribute(): int
    {
        if ($this->date_sortie_prevue && $this->is_current) {
            return max(0, Carbon::parse($this->date_sortie_prevue)->diffInDays(now()));
        }
        return 0;
    }

    public function getTotalDaysAttribute(): int
    {
        if ($this->date_entree && $this->date_sortie_prevue) {
            return Carbon::parse($this->date_entree)->diffInDays($this->date_sortie_prevue);
        }
        return 0;
    }

    public function getDaysStayedAttribute(): int
    {
        if ($this->date_entree) {
            $endDate = $this->date_sortie_effective ?: now();
            return Carbon::parse($this->date_entree)->diffInDays($endDate);
        }
        return 0;
    }

    public function getPaymentStatusAttribute(): string
    {
        if ($this->montant_restant <= 0) {
            return 'payé';
        } elseif ($this->montant_verse > 0) {
            return 'partiel';
        } else {
            return 'impayé';
        }
    }

    public function getDepositStatusAttribute(): string
    {
        if ($this->caution_versee > 0 && $this->caution_rendue > 0) {
            return 'rendue';
        } elseif ($this->caution_versee > 0) {
            return 'versée';
        } else {
            return 'non_versée';
        }
    }

    public function getIncidentsCountAttribute(): int
    {
        return $this->incidents()->count();
    }

    public function getActiveIncidentsCountAttribute(): int
    {
        return $this->incidents()->whereIn('status', ['ouvert', 'en_cours'])->count();
    }

    // Méthodes d'état
    public function activate(): bool
    {
        return $this->update(['status' => 'actif']);
    }

    public function complete(): bool
    {
        $this->date_sortie_effective = now();
        $this->status = 'terminé';

        // Marquer le logement comme disponible
        if ($this->logement) {
            $this->logement->markAsAvailable();
        }

        return $this->save();
    }

    public function cancel(): bool
    {
        $this->status = 'annulé';

        // Marquer le logement comme disponible
        if ($this->logement) {
            $this->logement->markAsAvailable();
        }

        return $this->save();
    }

    public function confirm(): bool
    {
        return $this->update(['status' => 'confirmé']);
    }

    // Méthodes de paiement
    public function addPayment(float $amount, array $data = []): Paiement
    {
        $payment = $this->paiements()->create(array_merge([
            'montant' => $amount,
            'date_paiement' => now(),
            'mode_paiement' => 'espèces',
            'status' => 'validé',
        ], $data));

        $this->refresh();
        $this->updatePaymentBalance();

        return $payment;
    }

    public function updatePaymentBalance(): void
    {
        $totalPaid = $this->paiements()->where('status', 'validé')->sum('montant');

        $this->update([
            'montant_verse' => $totalPaid,
            'montant_restant' => max(0, $this->montant_total - $totalPaid),
        ]);
    }

    public function addDeposit(float $amount): bool
    {
        return $this->update([
            'caution_versee' => $amount,
        ]);
    }

    public function returnDeposit(float $amount = null): bool
    {
        $returnAmount = $amount ?? $this->caution_versee;

        return $this->update([
            'caution_rendue' => $returnAmount,
        ]);
    }

    // Validation
    public function canBeActivated(): bool
    {
        return $this->is_confirmed &&
               !$this->has_pending_payments &&
               $this->logement?->is_available;
    }

    public function canBeCompleted(): bool
    {
        return $this->is_active && $this->date_entree < now();
    }

    public function getHasPendingPaymentsAttribute(): bool
    {
        return $this->payment_status !== 'payé';
    }

    public function getHasActiveIncidentsAttribute(): bool
    {
        return $this->active_incidents_count > 0;
    }

    // Événements du modèle
    protected static function boot()
    {
        parent::boot();

        static::created(function ($sejour) {
            // Générer une référence de contrat si vide
            if (empty($sejour->reference_contrat)) {
                $sejour->update([
                    'reference_contrat' => 'CONTRAT-' . str_pad($sejour->id, 6, '0', STR_PAD_LEFT)
                ]);
            }

            // Marquer le logement comme occupé si le séjour est actif
            if ($sejour->is_active && $sejour->logement) {
                $sejour->logement->markAsOccupied();
            }
        });

        static::updated(function ($sejour) {
            // Mettre à jour le statut du logement si le statut du séjour change
            if ($sejour->isDirty('status')) {
                if ($sejour->logement) {
                    if ($sejour->is_active) {
                        $sejour->logement->markAsOccupied();
                    } elseif ($sejour->is_completed || $sejour->is_cancelled) {
                        $sejour->logement->markAsAvailable();
                    }
                }
            }

            // Mettre à jour les métriques de la résidence
            if ($sejour->logement && $sejour->logement->residence) {
                $sejour->logement->residence->calculateOccupancyRate();
            }
        });
    }
}
