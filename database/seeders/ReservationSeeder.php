<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Logement;
use App\Models\Client;
use App\Models\Reservation;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $logement = Logement::find(2);
        $client = Client::find(2);
        Reservation::create([
            'logement_id' => $logement->id,
            'client_id' => $client->id,
            'date_debut' => now()->addDays(7),
            'date_fin' => now()->addDays(12),
            'status' => 'en_attente',
            'commentaires' => 'Première réservation future.'
        ]);
    }
}

