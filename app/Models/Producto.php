<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;
    protected $table = 'productos'; // Nombre exacto de la tabla en la BD
    protected $fillable = ['id_bodega', 'id_puerto', 'nombre', 'descripcion', 'precio'];

    public function bodega()
    {
        return $this->belongsTo(Bodega::class, 'id_bodega');
    }

    public function puerto()
    {
        return $this->belongsTo(Puerto::class, 'id_puerto');
    }
}
