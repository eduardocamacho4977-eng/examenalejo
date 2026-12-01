<?php

use App\Http\Controllers\EquiposController;
use App\Http\Controllers\JugadoresController;
use App\Http\Controllers\GolesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('equipos', [EquiposController::class, 'apiIndex']);
Route::post('equipos', [EquiposController::class, 'apiStore']);
Route::get('equipos/{id}', [EquiposController::class, 'apiShow'])->name('equipos.show');
Route::put('equipos/{id}', [EquiposController::class, 'apiUpdate'])->name('equipos.update');
Route::delete('equipos/{id}', [EquiposController::class, 'apiDestroy'])->name('equipos.destroy');

Route::get('jugadores', [JugadoresController::class, 'apiIndex']);
Route::post('jugadores', [JugadoresController::class, 'apiStore']);
Route::get('jugadores/{id}', [JugadoresController::class, 'apiShow'])->name('jugadores.show');
Route::put('jugadores/{id}', [JugadoresController::class, 'apiUpdate'])->name('jugadores.update');
Route::delete('jugadores/{id}', [JugadoresController::class, 'apiDestroy'])->name('jugadores.destroy');

Route::get('goles', [GolesController::class, 'apiIndex']);
Route::post('goles', [GolesController::class, 'apiStore']);
Route::get('goles/{id}', [GolesController::class, 'apiShow'])->name('goles.show');
Route::put('goles/{id}', [GolesController::class, 'apiUpdate'])->name('goles.update');
Route::delete('goles/{id}', [GolesController::class, 'apiDestroy'])->name('goles.destroy');

