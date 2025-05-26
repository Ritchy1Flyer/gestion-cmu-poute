<?php

namespace Database\Seeders;

use App\Enums\Profil;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                User::create([
            'nom' => 'Admin',
            'prenom' => 'Principal',
            'email' => 'admin@example.com',
            'profil' => Profil::Admin,
            'password' => Hash::make('password'),
        ]);

        User::create([
            'nom' => 'Jean',
            'prenom' => 'Gerant',
            'email' => 'gerant@example.com',
            'profil' => Profil::Gerant,
            'password' => Hash::make('password'),
        ]);

        User::create([
            'nom' => 'Alice',
            'prenom' => 'Présidente',
            'email' => 'president@example.com',
            'profil' => Profil::President,
            'password' => Hash::make('password'),
        ]);

        User::create([
            'nom' => 'Marc',
            'prenom' => 'Vice',
            'email' => 'vp@example.com',
            'profil' => Profil::VicePresident,
            'password' => Hash::make('password'),
        ]);

        User::create([
            'nom' => 'Lina',
            'prenom' => 'AdherantPrincipal',
            'email' => 'adherantP@example.com',
            'profil' => Profil::AdherantPrincipal,
            'password' => Hash::make('password'),
        ]);

        User::create([
            'nom' => 'Lina',
            'prenom' => 'Membre',
            'email' => 'adherant@example.com',
            'profil' => Profil::Default,
            'password' => Hash::make('password'),
        ]);

        User::create([
            'nom' => 'Tom',
            'prenom' => 'Élève',
            'email' => 'eleve@example.com',
            'profil' => Profil::Eleve,
            'password' => Hash::make('password'),
        ]);
    }
}
