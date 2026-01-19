<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

route:: get ('/user', function (Request $request){

return $request->user();
})->middleware('auth:sanctum');

Route::get('/usuario', [UsuarioController::class, 'funlistar']);
Route::post('/usuario', [UsuarioController::class, 'funGuardar']);
Route::get('/usuario/{id}', [UsuarioController::class, 'funMostrar']);
Route::put('/usuario/{id}', [UsuarioController::class, 'funModificar']);
Route::delete('/usuario/{id}', [UsuarioController::class, 'funEliminar']);