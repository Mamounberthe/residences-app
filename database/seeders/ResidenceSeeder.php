<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Residence;

class ResidenceSeeder extends Seeder
{
    public function run(): void
    {
        Residence::create([
            'name' => 'Résidence du Centre',
            'address' => '10 avenue de la Liberté',
            'city' => 'Darsalam',
            'description' => 'Résidence A'
        ]);
        Residence::create([
            'name' => 'Radisson Collection',
            'address' => 'ACI',
            'city' => 'Bamako',
            'description' => 'Résidence B'
        ]);
    }
}

