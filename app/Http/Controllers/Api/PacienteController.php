<?php
namespace App\Http\Controllers\Api;  // Namespace actualizado

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller
{  // Listar (GET)
    public function index()
    {
        return Paciente::all();
    }

    // Crear una nueva (POST)
    public function store(Request $request)
    {
        $request->validate([
            'tipo_documento_id' => 'required',
            'numero_documento' => 'required',
            'nombre1' => 'required',
            'apellido1' => 'required',
            'genero_id' => 'required',
            'departamento_id' => 'required',
            'municipio_id' => 'required',
            'correo' => 'required'
        ]);

        return Paciente::create($request->all());
    }

    // Mostrar (GET)
    public function show($id)
    {
        return Paciente::findOrFail($id);
    }

    // Actualizar (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $paciente = Paciente::findOrFail($id);
 
        $request->validate([
            'id' => 'required',
            'tipo_documento_id' => 'required',
            'numero_documento' => 'required',
            'nombre1' => 'required',
            'apellido1' => 'required',
            'genero_id' => 'required',
            'departamento_id' => 'required',
            'municipio_id' => 'required',
            'correo' => 'sometimes|required|email'
        ]);

        $paciente->update($request->all());
        return $paciente;
    }

    // Eliminar (DELETE)
    public function destroy($id)
    {
        $paciente = Paciente::findOrFail($id);
        $paciente->delete();

        return response()->json(['message' => 'Eliminado correctamente'], 200);
    }
}