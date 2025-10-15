<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class FilamentUserSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario admin de Filament
        User::updateOrCreate(
            ['email' => 'admin@admin.com'], // evita duplicados
            [
                'name' => 'Administrador',
                'password' => bcrypt('12345'), // cambiar contraseña
            ]
        );
    }
}
