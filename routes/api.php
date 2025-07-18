<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UbicacionController;
use App\Http\Controllers\Api\TipoTransporteController;
use App\Http\Controllers\Api\BodegaController;
use App\Http\Controllers\Api\PuertoController;
use App\Http\Controllers\Api\TipoClienteController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\TipoProductoController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\OrdenServicioTransporteController;



// Rutas públicas
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Rutas protegidas (requieren autenticación)
// Route::middleware('auth:sanctum')->group(function () {
//     Route::apiResource('ubicaciones', UbicacionController::class);
//     Route::apiResource('tipo-transportes', TipoTransporteController::class);
//     Route::apiResource('bodegas', BodegaController::class);
//     Route::apiResource('puertos', PuertoController::class);
//     Route::apiResource('tipo-clientes', TipoClienteController::class);
//     Route::apiResource('clientes', ClienteController::class);
//     Route::apiResource('tipo-productos', TipoProductoController::class);
//     Route::apiResource('productos', ProductoController::class);
//     //Route::post('/orden', [OrdenServicioTransporteController::class, 'store']);
//     Route::apiResource('orden-servicios', OrdenServicioTransporteController::class);

// });

Route::middleware('cors')->group(function () {
    Route::apiResource('ubicaciones', UbicacionController::class);
    Route::apiResource('tipo-transportes', TipoTransporteController::class);
    Route::apiResource('bodegas', BodegaController::class);
    Route::apiResource('puertos', PuertoController::class);
    Route::apiResource('tipo-clientes', TipoClienteController::class);
    Route::apiResource('clientes', ClienteController::class);
    Route::apiResource('tipo-productos', TipoProductoController::class);
    Route::apiResource('productos', ProductoController::class);
    //Route::post('/orden', [OrdenServicioTransporteController::class, 'store']);
    Route::apiResource('orden-servicios', OrdenServicioTransporteController::class);

});