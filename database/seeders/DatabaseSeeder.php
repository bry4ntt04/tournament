<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Torneo;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@tournament.test'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'role' => 'admin'
            ]
        );

        Torneo::create([
            'user_id' => $admin->id,
            'nombre' => 'Torneo Relámpago UDH',
            'deporte' => 'Fútbol',
            'fecha_inicio' => now(),
            'formato' => 'Eliminación Directa',
            'estado' => 'Registrado'
        ]);

        Torneo::create([
            'user_id' => $admin->id,
            'nombre' => 'Copa eSports 2026',
            'deporte' => 'eSports',
            'fecha_inicio' => now(),
            'formato' => 'Liga (Todos contra todos)',
            'estado' => 'Pendiente'
        ]);
    }
}