<?php
namespace App\Http\Controllers\Api;  // Namespace actualizado

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // Listar todas las Cliente (GET)
    public function index()
    {
        return Cliente::all();
    }

    // Crear una nuevo Producto (POST)
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
        ]);

        return Cliente::create($request->all());
    }

    // Mostrar una   Producto (GET)
    public function show($id)
    {
        return Cliente::findOrFail($id);
    }

    // Actualizar una  Cliente (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);

        $cliente->validate([
            'nombre' => 'required|string|max:100,Cliente,' . $id
        ]);

        $cliente->update($request->all());
        return $cliente;
    }

    // Eliminar una  Cliente (DELETE)
    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();

        return response()->json(['message' => ' Cliente eliminado correctamente'], 200);
    }
}