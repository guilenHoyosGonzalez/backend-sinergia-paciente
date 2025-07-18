<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoProducto extends Model
{
    use HasFactory;
    protected $table = 'tipo_productos'; // Nombre exacto de la tabla en la BD
    protected $fillable = ['tipo_producto']; // Campo asignable masivamente
}
