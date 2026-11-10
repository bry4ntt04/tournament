<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Torneo;
use App\Models\Equipo;
use App\Models\Posicion;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@tournament.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Cliente de Prueba',
            'email' => 'cliente@tournament.test',
            'password' => Hash::make('password'),
            'role' => 'cliente',
        ]);

        $torneo1 = Torneo::create([
            'user_id' => $admin->id,
            'nombre' => 'Torneo Relámpago UDH',
            'deporte' => 'Fútbol',
            'fecha_inicio' => now()->addDays(7),
            'formato' => 'Liga (Todos contra todos)',
            'estado' => 'Registrado',
        ]);

        $torneo2 = Torneo::create([
            'user_id' => $admin->id,
            'nombre' => 'Copa eSports 2026',
            'deporte' => 'eSports',
            'fecha_inicio' => now()->addDays(14),
            'formato' => 'Eliminación Directa',
            'estado' => 'Registrado',
        ]);

        $equiposTorneo1 = [
            ['Los Halcones', 'Carlos Ramos'],
            ['Ingeniería FC', 'Luis Torres'],
            ['Sistemas United', 'Ana Quispe'],
            ['Los Pumas', 'José Vega'],
        ];

        foreach ($equiposTorneo1 as $datos) {
            $equipo = Equipo::create([
                'torneo_id' => $torneo1->id,
                'nombre' => $datos[0],
                'delegado' => $datos[1],
            ]);

            Posicion::create([
                'torneo_id' => $torneo1->id,
                'equipo_id' => $equipo->id,
            ]);
        }
    }
}