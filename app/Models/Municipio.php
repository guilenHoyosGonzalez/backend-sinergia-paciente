<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipio extends Model
{
    use HasFactory;

    protected $table = 'municipios'; // Nombre exacto de la tabla en la BD
    protected $fillable = ['departamento_id', 'nombre'];

    public function tipoCliente()
    {
        return $this->belongsTo(Departamento::class, 'id');
    }
}
