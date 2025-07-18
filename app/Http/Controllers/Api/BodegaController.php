<?php

namespace App\Http\Controllers\Api;

use App\Models\Bodega;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BodegaController extends Controller
{
    // Listar todas las bodega (GET)
    public function index()
    {
        return Bodega::all();
    }

    // Crear una nueva bodega (POST)
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100'
        ]);

        return Bodega::create($request->all());
    }

    // Mostrar una bodega específica (GET)
    public function show($id)
    {
        return Bodega::findOrFail($id);
    }

    // Actualizar una bodega (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $bodega = Bodega::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:100,bodega,' . $id
        ]);

        $bodega->update($request->all());
        return $bodega;
    }

    // Eliminar una bodega (DELETE)
    public function destroy($id)
    {
        $bodega = Bodega::findOrFail($id);
        $bodega->delete();

        return response()->json(['message' => 'bodega eliminada correctamente'], 200);
    }
}