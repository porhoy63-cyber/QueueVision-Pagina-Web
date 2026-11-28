<?php

use App\Http\Controllers\TurnoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'paginaintro');

Route::get('/turnos/crear', [TurnoController::class, 'crear']);
Route::post('/turnos', [TurnoController::class, 'guardar']);
Route::get('/turnos', [TurnoController::class, 'listar']);
Route::get('/turnos/{id}/editar', [TurnoController::class, 'editar'])->whereNumber('id');
Route::put('/turnos/{id}', [TurnoController::class, 'actualizar'])->whereNumber('id');