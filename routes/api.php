<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientesController;
use App\Http\Controllers\ProveedoresController;
use App\Http\Controllers\UserController; // Importar nuevo controlador

// Rutas públicas (no necesitan token)
Route::post('/login', [UserController::class, 'login']); // para generar token

// Rutas protegidas con Sanctum
Route::middleware('auth:sanctum')->group(function () {

    // Información del usuario autenticado
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // CRUD Clientes
    Route::apiResource('clientes', ClientesController::class);

    // CRUD Proveedores
    Route::apiResource('proveedores', ProveedoresController::class);

    // Cerrar sesión (revocar token)
    Route::post('/logout', [UserController::class, 'logout']);
});
