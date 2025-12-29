<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Residence;
use App\Models\Logement;

class LogementSeeder extends Seeder
{
    public function run(): void
    {
        $residence1 = Residence::first();
        $residence2 = Residence::find(2);
        Logement::create([
            'residence_id' => $residence1->id,
            'reference' => 'C-101',
            'type' => 'Studio',
            'status' => 'libre',
            'surface' => 30,
            'prix_nuit' => 400
        ]);
        Logement::create([
            'residence_id' => $residence1->id,
            'reference' => 'C-102',
            'type' => '2 pièces',
            'status' => 'libre',
            'surface' => 50,
            'prix_nuit' => 650
        ]);
        Logement::create([
            'residence_id' => $residence2->id,
            'reference' => 'B-201',
            'type' => 'Studio',
            'status' => 'libre',
            'surface' => 32,
            'prix_nuit' => 500
        ]);
    }
}

