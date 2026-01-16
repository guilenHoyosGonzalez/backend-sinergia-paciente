<?php
namespace App\Http\Controllers\Api;  // Namespace actualizado

use App\Http\Controllers\Controller;
use App\Models\Municipio;
use Illuminate\Http\Request;

class MunicipioController extends Controller
{  // Listar (GET)
    public function index()
    {
        return Municipio::all();
    }

    // Crear una nueva (POST)
    public function store(Request $request)
    {
        $request->validate([

            'departamento_id' => 'required',
            'nombre' => 'required',
        ]);

        return Municipio::create($request->all());
    }

    // Mostrar (GET)
    public function show($id)
    {
        return Municipio::findOrFail($id);
    }

    // Actualizar (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $municipio = Municipio::findOrFail($id);

        $request->validate(rules: [
            'id' => 'required,municipios,' . $id
        ]);

        $municipio->update($request->all());
        return $municipio;
    }

    // Eliminar (DELETE)
    public function destroy($id)
    {
        $municipio = Municipio::findOrFail($id);
        $municipio->delete();

        return response()->json(['message' => 'Eliminado correctamente'], 200);
    }
}