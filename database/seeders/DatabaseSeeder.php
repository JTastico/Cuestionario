<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // <-- ¡ESTA LÍNEA ES OBLIGATORIA!
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Usuarios
        User::factory()->create([
            'name' => 'Jamil Turpo',
            'email' => 'test@example.com',
            'password' => Hash::make('12345678'),
        ]);

        // 2. Dimensiones (Secciones)
        DB::table('sections')->insert([
            ['id' => 1, 'name' => 'Dimensión 1: Alcance del público objetivo', 'weight' => 25],
            ['id' => 2, 'name' => 'Dimensión 2: Calidad de los materiales de difusión', 'weight' => 20],
            ['id' => 3, 'name' => 'Dimensión 3: Uso de plataformas de difusión', 'weight' => 20],
            ['id' => 4, 'name' => 'Dimensión 4: Participación en eventos de difusión', 'weight' => 15],
            ['id' => 5, 'name' => 'Dimensión 5: Impacto de la difusión', 'weight' => 15],
            ['id' => 6, 'name' => 'Dimensión 6: Eficiencia de los recursos utilizados', 'weight' => 5],
        ]);

        // 3. OCDES
        DB::table('ocdes')->insert([
            ['id' => 1, 'name' => '1.0', 'description' => 'Ciencias naturales'],
            ['id' => 2, 'name' => '2.0', 'description' => 'Ingeniería, Tecnología'],
            ['id' => 3, 'name' => '3.0', 'description' => 'Ciencias médicas, Ciencias de la salud'],
            ['id' => 4, 'name' => '4.0', 'description' => 'Ciencias agrícolas'],
            ['id' => 5, 'name' => '5.0', 'description' => 'Ciencias sociales'],
            ['id' => 6, 'name' => '6.0', 'description' => 'Humanidades'],
        ]);

        // 4. CRLS
        for ($i = 1; $i <= 9; $i++) {
            DB::table('crls')->insert([
                'id' => $i,
                'name' => "CRL$i",
                'description' => "Descripción detallada para el nivel CRL$i...",
            ]);
        }

        // 5. TRLS
        for ($i = 1; $i <= 9; $i++) {
            DB::table('trls')->insert([
                'id' => $i,
                'name' => "TRL $i",
                'description' => "Descripción tecnológica para TRL $i...",
            ]);
        }

        // 6. ODSS
        DB::table('ods')->insert([
            ['id' => 1, 'name' => 'OBJETIVO 1', 'description' => 'Poner fin a la pobreza...'],
            ['id' => 13, 'name' => 'OBJETIVO 13', 'description' => 'Acción por el clima...'],
            ['id' => 17, 'name' => 'OBJETIVO 17', 'description' => 'Alianzas para lograr objetivos...'],
            ['id' => 270, 'name' => 'TODOS', 'description' => 'Incluye todos los ODS'],
        ]);
    }
}