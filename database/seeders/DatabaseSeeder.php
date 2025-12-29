<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Administrateur initial
        User::factory()->create([
            'name' => 'Administrateur',
            'email' => 'admin@agence.dev',
            'password' => bcrypt('Admin1234!'),
            'role' => 'admin',
        ]);

        // Gestionnaire initial (éventuel)
        User::factory()->create([
            'name' => 'Gestionnaire',
            'email' => 'gestion@agence.dev',
            'password' => bcrypt('Gestion1234!'),
            'role' => 'manager',
        ]);

        $this->call([
            ResidenceSeeder::class,
            LogementSeeder::class,
            ClientSeeder::class,
            SejourSeeder::class,
            ReservationSeeder::class,
        ]);

    }
}
