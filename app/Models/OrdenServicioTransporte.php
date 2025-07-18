<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenServicioTransporte extends Model
{
    use HasFactory;
    protected $table = 'orden_servicio_trasportes'; // Nombre exacto de la tabla en la BD
    protected $fillable = [
        'id_producto',
        'id_cliente',
        'id_tipo_transporte',
        'cantidad_productos',
        'fecha_entrega',
        'precio_envio',
        'placa_vehiculo',
        'numero_guia',
        'descuento',
        'puerto_entrega',
        'numero_flota'
    ];
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }


    public function tipoTrasporte()
    {
        return $this->belongsTo(TipoTransporte::class, 'id_tipo_transporte');
    }

}
