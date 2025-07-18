<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orden_servicio_trasportes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('id_producto')->constrained('productos');
            $table->foreignId('id_cliente')->constrained('clientes');
            $table->foreignId('id_tipo_transporte')->constrained('tipo_transportes');
            $table->integer('cantidad_productos');
            $table->date('fecha_entrega');
            $table->double('precio_envio');
            $table->string('placa_vehiculo');
            $table->string('numero_guia');
            $table->integer('descuento');
            $table->string('puerto_entrega');
            $table->integer('numero_flota');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orden_servicio_trasportes');
    }
};
