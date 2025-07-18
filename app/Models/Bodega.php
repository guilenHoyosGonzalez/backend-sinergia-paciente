<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bodega extends Model
{
    use HasFactory;
    protected $table = 'bodegas'; // Nombre exacto de la tabla en la BD
    protected $fillable = ['nombre', 'direccion', 'capacidad'];
}
