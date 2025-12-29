<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Reservation extends Model
{
    use HasFactory;
    protected $fillable = [
        'logement_id', 'client_id', 'date_debut', 'date_fin', 'status', 'commentaires'
    ];
    public function logement() {
        return $this->belongsTo(Logement::class);
    }
    public function client() {
        return $this->belongsTo(Client::class);
    }
}

