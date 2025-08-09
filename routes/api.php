<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\SectionController;
use App\Http\Controllers\Api\SenseiController;
use App\Http\Controllers\Api\HistoryController;
use App\Http\Controllers\Api\AuthController;

// Rutas públicas para login y registro
Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);

// Rutas protegidas por Sanctum (requieren autenticación)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('sections', [SectionController::class, 'index']);
    Route::post('sections', [SectionController::class, 'store']);
    Route::put('sections/{id}', [SectionController::class, 'update']);
    Route::delete('sections/{id}', [SectionController::class, 'destroy']);

    Route::get('senseis', [SenseiController::class, 'index']);
    Route::post('senseis', [SenseiController::class, 'store']);
    Route::put('senseis/{id}', [SenseiController::class, 'update']);
    Route::delete('senseis/{id}', [SenseiController::class, 'destroy']);

    Route::get('history', [HistoryController::class, 'index']);
    Route::post('history', [HistoryController::class, 'store']);
});

// Ruta para obtener el usuario autenticado (requiere autenticación)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
