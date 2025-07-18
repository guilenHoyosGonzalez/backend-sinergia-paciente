<?php

namespace App\Http\Controllers\Api;  // Namespace actualizado

use App\Http\Controllers\Controller;
use App\Models\Ubicacion;
use Illuminate\Http\Request;

class UbicacionController extends Controller
{
    // Listar todas las ubicaciones (GET)
    public function index()
    {
        return Ubicacion::all();
    }

    // Crear una nueva ubicación (POST)
    public function store(Request $request)
    {
        $request->validate([
            'ubicacion' => 'required|string|max:100'
        ]);

        return Ubicacion::create($request->all());
    }

    // Mostrar una ubicación específica (GET)
    public function show($id)
    {
        return Ubicacion::findOrFail($id);
    }

    // Actualizar una ubicación (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $ubicacion = Ubicacion::findOrFail($id);

        $request->validate([
            'ubicacion' => 'required|string|max:100|unique:ubicacion,ubicacion,' . $id
        ]);

        $ubicacion->update($request->all());
        return $ubicacion;
    }

    // Eliminar una ubicación (DELETE)
    public function destroy($id)
    {
        $ubicacion = Ubicacion::findOrFail($id);
        $ubicacion->delete();

        return response()->json(['message' => 'Ubicación eliminada correctamente'], 200);
    }
}