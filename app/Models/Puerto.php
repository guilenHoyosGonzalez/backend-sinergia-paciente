<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Puerto extends Model
{
    use HasFactory;
    protected $table = 'puertos'; // Nombre exacto de la tabla en la BD
    protected $fillable = ['nombre', 'direccion', 'capacidad_recepcion', 'id_ubicacion'];

    public function ubicacion()
    {
        return $this->belongsTo(Ubicacion::class, 'id_ubicacion');
    }
}
