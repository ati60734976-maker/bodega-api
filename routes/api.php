<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\RolController;
use App\Http\Controllers\Api\V1\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Rutas Públicas (Laptop 2)
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Rutas Privadas - Cualquier usuario autenticado (Laptop 3)
    Route::middleware('auth:api')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);

        // Rutas Exclusivas del Dueño de Bodega / Administrador (Laptop 3)
        Route::middleware('admin')->group(function () {
            Route::get('/roles', [RolController::class, 'index']);
            Route::apiResource('/usuarios', UsuarioController::class);
        });
    });

});