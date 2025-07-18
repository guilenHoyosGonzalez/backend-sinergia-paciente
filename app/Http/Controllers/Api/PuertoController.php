<?php
namespace App\Http\Controllers\Api;

use App\Models\Puerto;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PuertoController extends Controller
{
    public function index()
    {
        return Puerto::with('ubicacion')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'direccion' => 'required|string',
            'id_ubicacion' => 'required|exists:ubicaciones,id'
        ]);

        return Puerto::create($request->all());
    }

    public function show(Puerto $puerto)
    {
        return $puerto->load('ubicacion');
    }

    public function update(Request $request, Puerto $puerto)
    {
        $puerto->update($request->all());
        return $puerto;
    }

    public function destroy(Puerto $puerto)
    {
        $puerto->delete();
        return response(null, 204);
    }
}