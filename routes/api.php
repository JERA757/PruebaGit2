<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Retorna lista de estudiantes:
Route::get('/Estudiantes', [estudiantesController::class, 'index']);

// Retorna a una sólo estudiante: 
Route::get('/Estudiantes/{id}', [estudiantesController::class, 'show']);

// Crea a un nuevo estudiante: 
Route::post('/Estudiantes', [estudiantesController::class, 'store']);

// Actualiza a un estudiante: 
Route::put('/Estudiantes/{id}', [estudiantesController::class, 'update']); 

// Elimina a un estudiante: 
Route::delete('/Estudiantes/{id}', [estudiantesController::class, 'destroy']);

// Actualización parcial de los datos de un estudiante:
Route::patch('/Estudiantes/{id}', [estudiantesController::class, 'partialUpdate']);


