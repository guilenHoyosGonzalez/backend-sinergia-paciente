<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoTransporte extends Model
{
    use HasFactory;
    protected $table = 'tipo_transportes'; // Nombre exacto de la tabla
    protected $fillable = ['tipo_transporte']; // Campo asignable masivamente
}
