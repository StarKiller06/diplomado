<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientesController;
use App\Http\Controllers\ProveedoresController;

Route::apiResource('clientes', ClientesController::class);
Route::apiResource('proveedores', ProveedoresController::class);