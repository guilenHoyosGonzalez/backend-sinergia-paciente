<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoCliente extends Model
{
    use HasFactory;
    protected $table = 'tipo_clientes'; // Nombre exacto de la tabla en la BD
    protected $fillable = ['tipo_cliente']; // Campo asignable masivamente
}
