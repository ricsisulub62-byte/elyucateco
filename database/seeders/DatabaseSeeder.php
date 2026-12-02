<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate(
            ['email' => 'admin@elyucateco.com'], // <-- Pon aquí el correo que quieras dejar fijo
            [
                'name' => 'Administrador',       // <-- Pon aquí el nombre que saldrá en el perfil
                'password' => Hash::make('admin1234'), // <-- Pon aquí tu contraseña fija
            ]
        );
    }
}
