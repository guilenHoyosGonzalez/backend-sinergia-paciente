<?php
namespace App\Http\Controllers\Api;  // Namespace actualizado

use App\Http\Controllers\Controller;
use App\Models\OrdenServicioTransporte;
use Illuminate\Http\Request;

class OrdenServicioTransporteController extends Controller
{  // Listar todas las Orden Servicio Transporte (GET)
    public function index()
    {
        return OrdenServicioTransporte::all();
    }

    // Crear una nueva OrdenServicioTransporte (POST)
    public function store(Request $request)
    {
        $request->validate([
            'id_producto' => 'required'
        ]);

        return OrdenServicioTransporte::create($request->all());
    }

    // Mostrar una OrdenServicioTransporte(GET)
    public function show($id)
    {
        return OrdenServicioTransporte::findOrFail($id);
    }

    // Actualizar una OrdenServicioTransporte (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $ordenServicioTransporte = OrdenServicioTransporte::findOrFail($id);

        $request->validate(rules: [
            'id_producto' => 'required,orden_servicio_trasportes,' . $id
        ]);

        $ordenServicioTransporte->update($request->all());
        return $ordenServicioTransporte;
    }

    // Eliminar una ubicación (DELETE)
    public function destroy($id)
    {
        $ordenServicioTransporte = OrdenServicioTransporte::findOrFail($id);
        $ordenServicioTransporte->delete();

        return response()->json(['message' => 'Ubicación eliminada correctamente'], 200);
    }
}