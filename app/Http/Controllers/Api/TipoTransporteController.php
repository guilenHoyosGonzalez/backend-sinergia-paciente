<?php
namespace App\Http\Controllers\Api;  // Namespace actualizado

use App\Http\Controllers\Controller;
use App\Models\TipoTransporte;
use Illuminate\Http\Request;

class TipoTransporteController extends Controller
{
    // Listar todas las tipo Transporte (GET)
    public function index()
    {
        return TipoTransporte::all();
    }

    // Crear una nueva tipo Transporte (POST)
    public function store(Request $request)
    {
        $request->validate([
            'tipo_transporte' => 'required|string|max:100',
        ]);

        return TipoTransporte::create($request->all());
    }

    // Mostrar una tipo Transporte específica (GET)
    public function show($id)
    {
        return TipoTransporte::findOrFail($id);
    }

    // Actualizar una tipo Transporte (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $tipoTransporte = TipoTransporte::findOrFail($id);

        $request->validate([
            'tipo_transporte' => 'required|string|max:100,tipoTransporte,' . $id
        ]);

        $tipoTransporte->update($request->all());
        return $tipoTransporte;
    }

    // Eliminar una tipo Transporte (DELETE)
    public function destroy($id)
    {
        $tipoTransporte = TipoTransporte::findOrFail($id);
        $tipoTransporte->delete();

        return response()->json(['message' => 'Tipo Transporte eliminada correctamente'], 200);
    }
}