<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Depense extends Model
{
    use HasFactory;
    protected $fillable = [
        'residence_id', 'logement_id', 'montant', 'date_depense', 'categorie', 'description', 'fournisseur', 'facture_reference'
    ];
    public function residence() {
        return $this->belongsTo(Residence::class);
    }
    public function logement() {
        return $this->belongsTo(Logement::class);
    }
}

