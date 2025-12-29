<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;
    protected $fillable = [
        'firstname', 'lastname', 'email', 'phone', 'cin', 'adresse'
    ];
    public function sejours() {
        return $this->hasMany(Sejour::class);
    }
    public function reservations() {
        return $this->hasMany(Reservation::class);
    }
}

