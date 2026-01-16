<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;
    protected $table = 'pacientes'; // Nombre exacto de la tabla en la BD
    protected $fillable = [
        'tipo_documento_id',
        'numero_documento',
        'nombre1',
        'nombre2',
        'apellido1',
        'apellido2',
        'genero_id',
        'departamento_id',
        'municipio_id',
        'correo',
        'foto',
    ];
    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocumento::class, 'id');
    }

    public function genero()
    {
        return $this->belongsTo(Genero::class, 'id');
    }


     public function municipio()
    {
        return $this->belongsTo(Municipio::class, 'id');
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'id');
    }

}
