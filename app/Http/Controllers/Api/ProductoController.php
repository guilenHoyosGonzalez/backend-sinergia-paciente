<?php
namespace App\Http\Controllers\Api;  // Namespace actualizado

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // Listar todas las productos (GET)
    public function index()
    {
        return Producto::all();
    }

    // Crear una nuevo Producto (POST)
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
        ]);

        return Producto::create($request->all());
    }

    // Mostrar una   Producto (GET)
    public function show($id)
    {
        return Producto::findOrFail($id);
    }

    // Actualizar una  Producto (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $Producto = Producto::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:100,productos,' . $id
        ]);

        $Producto->update($request->all());
        return $Producto;
    }

    // Eliminar una  Producto (DELETE)
    public function destroy($id)
    {
        $Producto = Producto::findOrFail($id);
        $Producto->delete();

        return response()->json(['message' => ' Producto eliminada correctamente'], 200);
    }
}