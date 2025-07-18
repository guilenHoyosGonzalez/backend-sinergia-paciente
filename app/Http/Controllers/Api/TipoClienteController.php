<?php
namespace App\Http\Controllers\Api;  // Namespace actualizado

use App\Http\Controllers\Controller;
use App\Models\TipoCliente;
use Illuminate\Http\Request;

class TipoClienteController extends Controller
{
    // Listar todas las tipo TipoCliente (GET)
    public function index()
    {
        return TipoCliente::all();
    }

    // Crear una nueva Tipo Cliente (POST)
    public function store(Request $request)
    {
        $request->validate([
            'tipo_cliente' => 'required|string|max:100',
        ]);

        return TipoCliente::create($request->all());
    }

    // Mostrar una tipo Tipo Cliente (GET)
    public function show($id)
    {
        return TipoCliente::findOrFail($id);
    }

    // Actualizar una Tipo Cliente (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $tipoCliente = TipoCliente::findOrFail($id);

        $request->validate([
            'tipo_cliente' => 'required|string|max:100,tipo_clientes,' . $id
        ]);

        $tipoCliente->update($request->all());
        return $tipoCliente;
    }

    // Eliminar una Tipo Cliente (DELETE)
    public function destroy($id)
    {
        $tipoCliente = TipoCliente::findOrFail($id);
        $tipoCliente->delete();

        return response()->json(['message' => 'Tipo Cliente eliminada correctamente'], 200);
    }
}