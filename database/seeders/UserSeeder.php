<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        static $password;
        $password = $password ?: Hash::make('12345678');

        // 1. Crear Usuario Administrador
        User::create([
            'name'              => 'admin',
            'lastname'          => 'admin',
            'dni'               => '00000000A',
            'email'             => 'admin@baleartrek.com',
            'email_verified_at' => now(),
            'phone'             => '971123456',
            'password'          => $password,
            'status'            => 'yes', // Campo añadido
            'role_id'           => Role::where('name', 'admin')->value('id') ?? 1,
        ]);

        // 2. Cargar desde JSON (Ruta portable)
        $jsonPath = "c:\\temp\\baleartrek\\users.json";
        
        if (File::exists($jsonPath)) {
            $jsonData = File::get($jsonPath);
            $data = json_decode($jsonData, true);

            // Obtenemos el ID del rol guía
            $gestorRole = Role::where('name', 'guia')->value('id') ?? 2;

            // Accedemos a la estructura del JSON
            $usuaris = $data['usuaris']['usuari'] ?? [];

            foreach ($usuaris as $usuari) {
                User::create([
                    'name'              => $usuari['nom'],
                    'lastname'          => $usuari['llinatges'],
                    'dni'               => $usuari['dni'],
                    'email'             => $usuari['email'],
                    'email_verified_at' => now(),
                    'phone'             => $usuari['telefon'] ?? null,
                    'password'          => $password,
                    'status'            => 'yes', // Todos activos por defecto
                    'role_id'           => $gestorRole,
                ]);
            }
        } else {
            $this->command->error("No se ha encontrado el archivo JSON en: $jsonPath");
        }
    }
}