<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BebidaController;
use App\Http\Middleware\Autenticacion;

Route::middleware([Autenticacion::class])->group(function () {
    Route::get("/bebidas", [BebidaController::class, "Index"]);
    Route::get('/bebidas/{id}', [BebidaController::class, "Detalle"]);
    Route::post('/bebidas', [BebidaController::class, "Insertar"]);
    Route::delete('/bebidas/{id}', [BebidaController::class, "Eliminar"]) ;
    Route::put('/bebidas/{id}', [BebidaController::class, "Editar"]);
});