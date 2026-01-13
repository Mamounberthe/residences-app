<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Logement extends Model
{
    use HasFactory;

    protected $fillable = [
        'residence_id',
        'reference',
        'type',
        'status',
        'surface',
        'prix_nuit',
        'prix_mois',
        'loyer_mensuel',
        'caution',
        'nombre_pieces',
        'nombre_chambres',
        'nombre_salles_bain',
        'equipements',
        'description',
        'disponible_a_partir',
        'meuble',
        'etage',
        'orientation',
        'date_derniere_renovation'
    ];

    protected $casts = [
        'surface' => 'decimal:2',
        'prix_nuit' => 'decimal:2',
        'prix_mois' => 'decimal:2',
        'loyer_mensuel' => 'decimal:2',
        'caution' => 'decimal:2',
        'nombre_pieces' => 'integer',
        'nombre_chambres' => 'integer',
        'nombre_salles_bain' => 'integer',
        'equipements' => 'array',
        'meuble' => 'boolean',
        'etage' => 'integer',
        'disponible_a_partir' => 'date',
        'date_derniere_renovation' => 'date'
    ];

    protected $attributes = [
        'status' => 'libre',
        'surface' => 0.00,
        'prix_nuit' => 0.00,
        'loyer_mensuel' => 0.00,
        'caution' => 0.00,
        'nombre_pieces' => 1,
        'nombre_chambres' => 1,
        'nombre_salles_bain' => 1,
        'meuble' => false,
        'etage' => 0
    ];

    // Relations
    public function residence(): BelongsTo
    {
        return $this->belongsTo(Residence::class);
    }

    public function sejours(): HasMany
    {
        return $this->hasMany(Sejour::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function depenses(): HasMany
    {
        return $this->hasMany(Depense::class);
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }

    // Scopes
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', 'libre');
    }

    public function scopeOccupied(Builder $query): Builder
    {
        return $query->where('status', 'occupé');
    }

    public function scopeMaintenance(Builder $query): Builder
    {
        return $query->where('status', 'maintenance');
    }

    public function scopeReserved(Builder $query): Builder
    {
        return $query->where('status', 'réservé');
    }

    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeByResidence(Builder $query, int $residenceId): Builder
    {
        return $query->where('residence_id', $residenceId);
    }

    public function scopeWithActiveSejours(Builder $query): Builder
    {
        return $query->whereHas('sejours', function ($q) {
            $q->where('status', 'actif');
        });
    }

    public function scopeWithPendingIncidents(Builder $query): Builder
    {
        return $query->whereHas('incidents', function ($q) {
            $q->whereIn('status', ['ouvert', 'en_cours']);
        });
    }

    public function scopeFurnished(Builder $query): Builder
    {
        return $query->where('meuble', true);
    }

    public function scopeUnfurnished(Builder $query): Builder
    {
        return $query->where('meuble', false);
    }

    // Attributs calculés
    public function getIsAvailableAttribute(): bool
    {
        return $this->status === 'libre';
    }

    public function getIsOccupiedAttribute(): bool
    {
        return $this->status === 'occupé';
    }

    public function getIsUnderMaintenanceAttribute(): bool
    {
        return $this->status === 'maintenance';
    }

    public function getIsReservedAttribute(): bool
    {
        return $this->status === 'réservé';
    }

    public function getActiveSejourAttribute()
    {
        return $this->sejours()->where('status', 'actif')->first();
    }

    public function getCurrentClientAttribute()
    {
        $sejour = $this->activeSejour;
        return $sejour ? $sejour->client : null;
    }

    public function getPendingIncidentsCountAttribute(): int
    {
        return $this->incidents()->whereIn('status', ['ouvert', 'en_cours'])->count();
    }

    public function getMonthlyRevenueAttribute(): float
    {
        return $this->sejours()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('montant_total') ?? 0;
    }

    public function getMonthlyExpensesAttribute(): float
    {
        return $this->depenses()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('montant') ?? 0;
    }

    public function getOccupancyRateAttribute(): float
    {
        $totalDaysInMonth = now()->daysInMonth;
        $occupiedDays = $this->sejours()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', 'actif')
            ->sum('nombre_jours') ?? 0;

        return $totalDaysInMonth > 0 ? ($occupiedDays / $totalDaysInMonth) * 100 : 0;
    }

    // Accesseurs
    public function getPrixMoisAttribute($value)
    {
        // Si prix_mois est défini, l'utiliser
        if ($value !== null) {
            return $value;
        }
        
        // Sinon, calculer à partir de prix_nuit (30 jours)
        return $this->prix_nuit ? $this->prix_nuit * 30 : 0;
    }

    // Méthodes d'état
    public function markAsAvailable(): bool
    {
        return $this->update(['status' => 'libre']);
    }

    public function markAsOccupied(): bool
    {
        return $this->update(['status' => 'occupé']);
    }

    public function markAsMaintenance(): bool
    {
        return $this->update(['status' => 'maintenance']);
    }

    public function markAsReserved(): bool
    {
        return $this->update(['status' => 'réservé']);
    }

    // Méthodes de validation
    public function canBeBooked(): bool
    {
        return $this->is_available &&
               $this->pending_incidents_count === 0 &&
               (!isset($this->disponible_a_partir) || $this->disponible_a_partir <= now());
    }

    public function hasActiveSejour(): bool
    {
        return $this->sejours()->where('status', 'actif')->exists();
    }

    public function hasPendingIncidents(): bool
    {
        return $this->pending_incidents_count > 0;
    }

    // Formatage
    public function getFormattedSurfaceAttribute(): string
    {
        return number_format($this->surface, 2, ',', ' ') . ' m²';
    }

    public function getFormattedPrixNuitAttribute(): string
    {
        return number_format($this->prix_nuit, 0, ',', ' ') . ' FCFA';
    }

    public function getFormattedLoyerMensuelAttribute(): string
    {
        return number_format($this->loyer_mensuel, 0, ',', ' ') . ' FCFA';
    }

    public function getFormattedCautionAttribute(): string
    {
        return number_format($this->caution, 0, ',', ' ') . ' FCFA';
    }

    public function getFullReferenceAttribute(): string
    {
        return $this->residence ? $this->residence->name . ' - ' . $this->reference : $this->reference;
    }

    // Événements du modèle
    protected static function boot()
    {
        parent::boot();

        static::created(function ($logement) {
            // Mettre à jour les métriques de la résidence
            if ($logement->residence) {
                $logement->residence->calculateOccupancyRate();
            }
        });

        static::updated(function ($logement) {
            // Mettre à jour les métriques si le statut change
            if ($logement->isDirty('status') && $logement->residence) {
                $logement->residence->calculateOccupancyRate();
            }
        });

        static::deleting(function ($logement) {
            // Empêcher la suppression si des séjours existent
            if ($logement->sejours()->count() > 0) {
                throw new \Exception('Impossible de supprimer un logement avec des séjours.');
            }
        });
    }
}
