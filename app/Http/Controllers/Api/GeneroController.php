<?php
namespace App\Http\Controllers\Api;  // Namespace actualizado

use App\Http\Controllers\Controller;
use App\Models\Genero;
use Illuminate\Http\Request;

class GeneroController extends Controller
{  // Listar (GET)
    public function index()
    {
        return Genero::all();
    }

    // Crear una nueva (POST)
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
        ]);

        return Genero::create($request->all());
    }

    // Mostrar (GET)
    public function show($id)
    {
        return Genero::findOrFail($id);
    }

    // Actualizar (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $genero = Genero::findOrFail($id);

        $request->validate(rules: [
            'id' => 'required,genero,' . $id
        ]);

        $genero->update($request->all());
        return $genero;
    }

    // Eliminar (DELETE)
    public function destroy($id)
    {
        $genero = Genero::findOrFail($id);
        $genero->delete();

        return response()->json(['message' => 'Eliminado correctamente'], 200);
    }
}