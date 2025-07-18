<?php
namespace App\Http\Controllers\Api;  // Namespace actualizado

use App\Http\Controllers\Controller;
use App\Models\TipoProducto;
use Illuminate\Http\Request;

class TipoProductoController extends Controller
{
    // Listar todas las tipo Transporte (GET)
    public function index()
    {
        return TipoProducto::all();
    }

    // Crear una nueva Tipo Producto (POST)
    public function store(Request $request)
    {
        $request->validate([
            'tipo_producto' => 'required|string|max:100',
        ]);

        return TipoProducto::create($request->all());
    }

    // Mostrar una tipo Tipo Producto (GET)
    public function show($id)
    {
        return TipoProducto::findOrFail($id);
    }

    // Actualizar una Tipo Producto (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $tipoProducto = TipoProducto::findOrFail($id);

        $request->validate([
            'tipo_producto' => 'required|string|max:100,tipo_productos,' . $id
        ]);

        $tipoProducto->update($request->all());
        return $tipoProducto;
    }

    // Eliminar una Tipo Producto (DELETE)
    public function destroy($id)
    {
        $tipoProducto = TipoProducto::findOrFail($id);
        $tipoProducto->delete();

        return response()->json(['message' => 'Tipo Producto eliminada correctamente'], 200);
    }
}