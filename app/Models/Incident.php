<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Incident extends Model
{
    use HasFactory;
    protected $fillable = [
        'logement_id', 'sejour_id', 'titre', 'description', 'status', 'user_id', 'resolution', 'date_resolution'
    ];
    public function logement() {
        return $this->belongsTo(Logement::class);
    }
    public function sejour() {
        return $this->belongsTo(Sejour::class);
    }
    public function user() {
        return $this->belongsTo(\App\Models\User::class);
    }

       public function scopePending(Builder $query): Builder
    {
        return $query->whereIn('status', ['ouvert', 'en_cours']);
    }
}
