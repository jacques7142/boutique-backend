<?php

// database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Propriétaire
        User::create([
            'name' => 'Propriétaire Principal',
            'email' => 'proprietaire@boutique.tg',
            'password' => Hash::make('password123'),
            'role' => 'proprietaire',
            'phone' => '+228 90 00 00 01',
            'is_active' => true,
        ]);

        // Gérant
        User::create([
            'name' => 'Gérant Boutique',
            'email' => 'gerant@boutique.tg',
            'password' => Hash::make('password123'),
            'role' => 'gerant',
            'phone' => '+228 90 00 00 02',
            'is_active' => true,
        ]);

        // Vendeurs
        User::create([
            'name' => 'Jean Kofi',
            'email' => 'jean@boutique.tg',
            'password' => Hash::make('password123'),
            'role' => 'vendeur',
            'phone' => '+228 90 00 00 03',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Marie Afi',
            'email' => 'marie@boutique.tg',
            'password' => Hash::make('password123'),
            'role' => 'vendeur',
            'phone' => '+228 90 00 00 04',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Paul Mensah',
            'email' => 'paul@boutique.tg',
            'password' => Hash::make('password123'),
            'role' => 'vendeur',
            'phone' => '+228 90 00 00 05',
            'is_active' => false, // Compte désactivé
        ]);
    }
}
