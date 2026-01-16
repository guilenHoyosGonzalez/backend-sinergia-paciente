<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PacientesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pacientes')->insert([
            [
                'tipo_documento_id' => 1,
                'numero_documento' => '123456789',
                'nombre1' => 'Guillen',
                'nombre2' => 'Andres',
                'apellido1' => 'Hoyos',
                'apellido2' => 'Gonzalez',
                'genero_id' => 1,
                'departamento_id' => 1,
                'municipio_id' => 1,
                'correo' => 'juan@example.com',
                'foto' => null,
            ],

        ]);


    }
}