<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquiposController;
use App\Http\Controllers\JugadoresController;
use App\Http\Controllers\GolesController;
use App\Http\Controllers\ConsultasController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

        Route::get('/consultas', [ConsultasController::class, 'consultas'])->name('consultas');
        
        Route::get('equipos/list', [EquiposController::class, 'index'])->name('equipos.index');
        Route::get('equipos/create', [EquiposController::class, 'create'])->name('equipos.create');
        Route::get('equipos/{id}', [EquiposController::class, 'show'])->name('equipos.show');
        Route::get('equipos/{id}/edit', [EquiposController::class, 'edit'])->name('equipos.edit');
        Route::put('equipos/{id}', [EquiposController::class, 'update'])->name('equipos.update');
        Route::delete('equipos/{id}', [EquiposController::class, 'destroy'])->name('equipos.destroy');
        Route::post('equipos/store', [EquiposController::class, 'store'])->name('equipos.store');

        Route::get('jugadores/list', [JugadoresController::class, 'index'])->name('jugadores.index');
        Route::get('jugadores/create', [JugadoresController::class, 'create'])->name('jugadores.create');
        Route::get('jugadores/{id}', [JugadoresController::class, 'show'])->name('jugadores.show');
        Route::get('jugadores/{id}/edit', [JugadoresController::class, 'edit'])->name('jugadores.edit');
        Route::put('jugadores/{id}', [JugadoresController::class, 'update'])->name('jugadores.update');
        Route::delete('jugadores/{id}', [JugadoresController::class, 'destroy'])->name('jugadores.destroy');
        Route::post('jugadores/store', [JugadoresController::class, 'store'])->name('jugadores.store');

        Route::get('goles/list', [GolesController::class, 'index'])->name('goles.index');
        Route::get('goles/create', [GolesController::class, 'create'])->name('goles.create');
        Route::get('goles/{id}', [GolesController::class, 'show'])->name('goles.show');
        Route::get('goles/{id}/edit', [GolesController::class, 'edit'])->name('goles.edit');
        Route::put('goles/{id}', [GolesController::class, 'update'])->name('goles.update');
        Route::delete('goles/{id}', [GolesController::class, 'destroy'])->name('goles.destroy');
        Route::post('goles/store', [GolesController::class, 'store'])->name('goles.store');

