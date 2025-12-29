<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;


class Paiement extends Model
{
    use HasFactory;
    protected $fillable = [
        'sejour_id', 'montant', 'date_paiement', 'mode_paiement', 'reference', 'notes'
    ];
    public function sejour() {
        return $this->belongsTo(Sejour::class);
    }

      public function scopePending(Builder $query): Builder
    {
        $columns = ['status', 'etat', 'statut', 'state'];

        foreach ($columns as $column) {
            if (Schema::hasColumn('paiements', $column)) {
                return $query->where($column, 'en_attente');
            }
        }

        // Si aucune colonne de statut n'est trouvée, retourner une requête vide
        return $query->where('id', 0);
    }
}

