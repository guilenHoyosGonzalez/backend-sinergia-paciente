<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DepartamentoController;
use App\Http\Controllers\Api\GeneroController;
use App\Http\Controllers\Api\MunicipioController;
use App\Http\Controllers\Api\PacienteController;
use App\Http\Controllers\Api\TipoDocumentoController;


// Rutas publicas
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::apiResource('departamento', DepartamentoController::class);
Route::apiResource('genero', GeneroController::class);
Route::apiResource('municipio', MunicipioController::class);
Route::apiResource('tipo-documento', TipoDocumentoController::class);
Route::apiResource('paciente', PacienteController::class);