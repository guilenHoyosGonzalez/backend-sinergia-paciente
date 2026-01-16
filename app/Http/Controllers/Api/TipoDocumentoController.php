<?php
namespace App\Http\Controllers\Api;  // Namespace actualizado

use App\Http\Controllers\Controller;
use App\Models\TipoDocumento;
use Illuminate\Http\Request;

class TipoDocumentoController extends Controller
{  // Listar (GET)
    public function index()
    {
        return TipoDocumento::all();
    }

    // Crear una nueva (POST)
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
        ]);

        return TipoDocumento::create($request->all());
    }

    // Mostrar (GET)
    public function show($id)
    {
        return TipoDocumento::findOrFail($id);
    }

    // Actualizar (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $tipoDocumento = TipoDocumento::findOrFail($id);

        $request->validate(rules: [
            'id' => 'required,tipos_documento,' . $id
        ]);

        $tipoDocumento->update($request->all());
        return $tipoDocumento;
    }

    // Eliminar (DELETE)
    public function destroy($id)
    {
        $tipoDocumento = TipoDocumento::findOrFail($id);
        $tipoDocumento->delete();

        return response()->json(['message' => 'Eliminado correctamente'], 200);
    }
}