<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Residence extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'city',
        'description',
        'status',
        'postal_code',
        'country',
        'contact_phone',
        'contact_email',
        'total_logements',
        'logements_occupes',
        'taux_occupation',
        'loyer_moyen',
        'revenus_mensuels',
        'depenses_mensuelles'
    ];

    protected $casts = [
        'total_logements' => 'integer',
        'logements_occupes' => 'integer',
        'taux_occupation' => 'decimal:2',
        'loyer_moyen' => 'decimal:2',
        'revenus_mensuels' => 'decimal:2',
        'depenses_mensuelles' => 'decimal:2',
    ];

    protected $attributes = [
        'status' => 'active',
        'country' => 'Sénégal',
        'total_logements' => 0,
        'logements_occupes' => 0,
        'taux_occupation' => 0.00,
        'loyer_moyen' => 0.00,
        'revenus_mensuels' => 0.00,
        'depenses_mensuelles' => 0.00,
    ];

    // Relations
    public function logements(): HasMany
    {
        return $this->hasMany(Logement::class);
    }

    public function depenses(): HasMany
    {
        return $this->hasMany(Depense::class);
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }

    public function sejours(): HasManyThrough
    {
        return $this->hasManyThrough(Sejour::class, Logement::class);
    }

    // Scopes
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', 'inactive');
    }

    public function scopeMaintenance(Builder $query): Builder
    {
        return $query->where('status', 'maintenance');
    }

    public function scopeWithAvailableLogements(Builder $query): Builder
    {
        return $query->whereHas('logements', function ($q) {
            $q->where('status', 'libre');
        });
    }

    public function scopeByCity(Builder $query, string $city): Builder
    {
        return $query->where('city', $city);
    }

    // Attributs calculés
    public function getFullAddressAttribute(): string
    {
        $parts = [];

        if ($this->address) {
            $parts[] = $this->address;
        }

        if ($this->postal_code) {
            $parts[] = $this->postal_code;
        }

        if ($this->city) {
            $parts[] = $this->city;
        }

        if ($this->country) {
            $parts[] = $this->country;
        }

        return implode(', ', $parts);
    }

    public function getAvailableLogementsCountAttribute(): int
    {
        return $this->logements()->where('status', 'libre')->count();
    }

    public function getOccupiedLogementsCountAttribute(): int
    {
        return $this->logements()->where('status', 'occupé')->count();
    }

    public function getActiveIncidentsCountAttribute(): int
    {
        return $this->incidents()->whereIn('status', ['ouvert', 'en_cours'])->count();
    }

    public function getActiveSejoursCountAttribute(): int
    {
        return $this->sejours()->where('status', 'actif')->count();
    }

    public function getResultatNetMensuelAttribute(): float
    {
        return $this->revenus_mensuels - $this->depenses_mensuelles;
    }

    public function getIsFullAttribute(): bool
    {
        return $this->taux_occupation >= 100;
    }

    public function getHasAvailableRoomsAttribute(): bool
    {
        return $this->available_logements_count > 0;
    }

    // Méthodes de calcul
    public function calculateOccupancyRate(): float
    {
        $total = $this->logements()->count();
        $occupied = $this->logements()->where('status', 'occupé')->count();

        if ($total > 0) {
            $rate = ($occupied / $total) * 100;
        } else {
            $rate = 0;
        }

        $this->update([
            'total_logements' => $total,
            'logements_occupes' => $occupied,
            'taux_occupation' => $rate,
        ]);

        return $rate;
    }

    public function calculateAverageRent(): float
    {
        $average = $this->logements()->avg('loyer_mensuel') ?? 0;

        $this->update(['loyer_moyen' => $average]);

        return $average;
    }

    public function updateMonthlyMetrics(): void
    {
        $this->calculateOccupancyRate();
        $this->calculateAverageRent();
        $this->calculateMonthlyRevenue();
        $this->calculateMonthlyExpenses();
    }

    public function calculateMonthlyRevenue(): float
    {
        $monthlyRevenue = $this->sejours()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('montant_total') ?? 0;

        $this->update(['revenus_mensuels' => $monthlyRevenue]);

        return $monthlyRevenue;
    }

    public function calculateMonthlyExpenses(): float
    {
        $monthlyExpenses = $this->depenses()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('montant') ?? 0;

        $this->update(['depenses_mensuelles' => $monthlyExpenses]);

        return $monthlyExpenses;
    }

    // Méthodes d'état
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    public function isUnderMaintenance(): bool
    {
        return $this->status === 'maintenance';
    }

    public function activate(): bool
    {
        return $this->update(['status' => 'active']);
    }

    public function deactivate(): bool
    {
        return $this->update(['status' => 'inactive']);
    }

    public function putUnderMaintenance(): bool
    {
        return $this->update(['status' => 'maintenance']);
    }

    // Événements du modèle
    protected static function boot()
    {
        parent::boot();

        static::created(function ($residence) {
            $residence->updateMonthlyMetrics();
        });

        static::updated(function ($residence) {
            // Recalculer les métriques si certains champs changent
            if ($residence->isDirty(['total_logements', 'logements_occupes'])) {
                $residence->calculateOccupancyRate();
            }
        });

        static::deleting(function ($residence) {
            // Empêcher la suppression si des logements existent
            if ($residence->logements()->count() > 0) {
                throw new \Exception('Impossible de supprimer une résidence avec des logements.');
            }
        });
    }
}
