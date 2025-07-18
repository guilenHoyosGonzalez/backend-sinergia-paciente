<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    use HasFactory;
    protected $table = 'ubicaciones'; // Nombre exacto de la tabla en la BD
    protected $fillable = ['ubicacion']; // Campo asignable masivamente
}
