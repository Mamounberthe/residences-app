<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        Client::create([
            'firstname' => 'Mohamed',
            'lastname' => 'El Amrani',
            'email' => 'mohamed.client@mail.com',
            'phone' => '0601122334',
            'cin' => 'AA123456',
            'adresse' => 'Rabat centre'
        ]);
        Client::create([
            'firstname' => 'Sarah',
            'lastname' => 'Ben Ali',
            'email' => 'sarah.ali@mail.com',
            'phone' => '0665231901',
            'cin' => 'BB654321',
            'adresse' => 'Casa Anfa'
        ]);
    }
}

