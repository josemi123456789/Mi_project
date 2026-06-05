<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DemandApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Ruta para que Python lea los datos (GET)
Route::get('/historial-demanda', [DemandApiController::class, 'getDemandData']);

// Ruta para que Python guarde la predicción (POST)
Route::post('/guardar-prediccion', [DemandApiController::class, 'savePrediction']);