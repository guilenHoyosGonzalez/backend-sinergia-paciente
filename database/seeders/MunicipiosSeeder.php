<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MunicipiosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('municipios')->insert([
            ['departamento_id' => 1, 'nombre' => 'Cali'],
            ['departamento_id' => 1, 'nombre' => 'Palmira'],
            ['departamento_id' => 2, 'nombre' => 'Medellin'],
            ['departamento_id' => 2, 'nombre' => 'Envigado'],
            ['departamento_id' => 3, 'nombre' => 'Bogota'],
            ['departamento_id' => 3, 'nombre' => 'Soacha'],
            ['departamento_id' => 4, 'nombre' => 'Bucaramanga'],
            ['departamento_id' => 4, 'nombre' => 'Floridablanca'],
            ['departamento_id' => 5, 'nombre' => 'Cartagena'],
            ['departamento_id' => 5, 'nombre' => 'ibague'],
        ]);

    }
}