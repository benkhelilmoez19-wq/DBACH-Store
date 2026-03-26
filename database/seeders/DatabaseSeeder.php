<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Création de l'administrateur MOEZ DBACH
        User::updateOrCreate(
            ['email' => 'benkhelilmoez19@gmail.com'], // Vérifie si l'email existe déjà
            [
                'name' => 'Ben Khelil Moez',
                'password' => Hash::make('12345678'), // Mot de passe haché
                'role' => 'admin', // Assure-toi d'avoir une colonne 'role' dans ta table users
                'email_verified_at' => now(),
            ]
        );

        echo "Compte Admin créé avec succès m3alem ! \n";
    }
}