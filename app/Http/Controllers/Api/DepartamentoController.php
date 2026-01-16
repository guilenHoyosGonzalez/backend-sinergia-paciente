<?php
namespace App\Http\Controllers\Api;  // Namespace actualizado

use App\Http\Controllers\Controller;
use App\Models\Departamento;
use Illuminate\Http\Request;

class DepartamentoController extends Controller
{  // Listar (GET)
    public function index()
    {
        return Departamento::all();
    }

    // Crear una nueva (POST)
    public function store(Request $request)
    {
        $request->validate([
             'nombre' => 'required',
        ]);

        return Departamento::create($request->all());
    }

    // Mostrar (GET)
    public function show($id)
    {
        return Departamento::findOrFail($id);
    }

    // Actualizar (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $departamento = Departamento::findOrFail($id);

        $request->validate(rules: [
            'id' => 'required,departamentos,' . $id
        ]);

        $departamento->update($request->all());
        return $departamento;
    }

    // Eliminar (DELETE)
    public function destroy($id)
    {
        $departamento = Departamento::findOrFail($id);
        $departamento->delete();

        return response()->json(['message' => 'Eliminado correctamente'], 200);
    }
}