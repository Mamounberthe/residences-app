<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom',
        'prenom',
        'email',
        'telephone',
        'adresse',
        'cin',
        'date_naissance',
        'lieu_naissance',
        'nationalite',
        'profession',
        'photo',
        'documents',
        'notes',
        'statut',
        'infos_bancaires',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'documents' => 'array',
    ];

    protected $dates = [
        'date_naissance',
        'created_at',
        'updated_at',
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contrats(): HasMany
    {
        return $this->hasMany(Contrat::class);
    }

    public function sejours(): HasMany
    {
        return $this->hasMany(Sejour::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }

    public function recus(): HasMany
    {
        return $this->hasMany(Recu::class);
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }

    // Scopes
    public function scopeActifs($query)
    {
        return $query->where('statut', 'actif');
    }

    public function scopeInactifs($query)
    {
        return $query->where('statut', 'inactif');
    }

    public function scopeSuspendus($query)
    {
        return $query->where('statut', 'suspendu');
    }

    // Attributs calculés
    public function getNomCompletAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    // Accessors pour compatibilité avec la vue
    public function getFullNameAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getFirstNameAttribute(): string
    {
        return $this->prenom;
    }

    public function getLastNameAttribute(): string
    {
        return $this->nom;
    }

    public function getAgeAttribute(): int
    {
        return $this->date_naissance->age;
    }

    public function getFormattedDateNaissanceAttribute(): string
    {
        return $this->date_naissance->format('d/m/Y');
    }

    public function getFormattedTelephoneAttribute(): string
    {
        return $this->telephone;
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }

    public function getNombreContratsActifsAttribute(): int
    {
        return $this->contrats()->where('status', 'signe')->count();
    }

    public function getNombreSejoursActifsAttribute(): int
    {
        return $this->sejours()->where('status', 'actif')->count();
    }

    public function getTotalDepensesAttribute(): float
    {
        return $this->paiements()->sum('montant');
    }

    // Méthodes
    public function estActif(): bool
    {
        return $this->statut === 'actif';
    }

    public function peutReserver(): bool
    {
        return $this->estActif() && $this->user;
    }

    public function aContratActif(): bool
    {
        return $this->nombre_contrats_actifs > 0;
    }

    public function aSejourActif(): bool
    {
        return $this->nombre_sejours_actifs > 0;
    }

    // Événements du modèle
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($client) {
            if (empty($client->statut)) {
                $client->statut = 'actif';
            }
        });
    }
}

