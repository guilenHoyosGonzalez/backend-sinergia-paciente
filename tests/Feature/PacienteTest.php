<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PacienteTest extends TestCase
{
    use RefreshDatabase; // Esto limpia la BD en cada prueba

    /** @test */
    public function puede_crear_un_paciente()
    {
        $response = $this->postJson('/api/pacientes', [
            'tipo_documento_id' => 1,
            'numero_documento' => '987654321',
            'nombre1' => 'Ana',
            'apellido1' => 'Ramírez',
            'genero_id' => 2,
            'departamento_id' => 2,
            'municipio_id' => 3,
            'correo' => 'ana@example.com',
        ]);

        $response->assertStatus(201); // Esperamos que se cree correctamente
        $this->assertDatabaseHas('pacientes', [
            'numero_documento' => '987654321',
            'correo' => 'ana@example.com',
        ]);
    }
}