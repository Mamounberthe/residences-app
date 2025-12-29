<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Logement;
use App\Models\Client;
use App\Models\Sejour;

class SejourSeeder extends Seeder
{
    public function run(): void
    {
        $logement = Logement::first();
        $client = Client::first();
        Sejour::create([
            'logement_id' => $logement->id,
            'client_id' => $client->id,
            'date_entree' => now()->subDays(2),
            'date_sortie_prevue' => now()->addDays(5),
            'status' => 'actif',
            'observations' => 'Séjour de test'
        ]);
    }
}

