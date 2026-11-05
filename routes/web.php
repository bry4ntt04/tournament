<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TorneoController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\PartidoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'cliente') {
        return redirect()->route('cliente.dashboard');
    }
    abort(403, 'No tienes un rol asignado válido.');
})->middleware(['auth', 'verified'])->name('dashboard');

// ADMIN Vistas
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Acceso denegado.');
        }
        $torneos = \App\Models\Torneo::all();
        return view('admin.dashboard', compact('torneos'));
    })->name('dashboard');
});

// CLIENTE Vistas
Route::middleware(['auth'])->prefix('cliente')->name('cliente.')->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role !== 'cliente') {
            abort(403, 'Acceso denegado.');
        }
        $misInscripciones = [['id' => 1, 'torneo' => 'Torneo Relámpago UDH', 'estado' => 'Inscrito']];
        return view('cliente.dashboard', compact('misInscripciones'));
    })->name('dashboard');
});

Route::middleware('auth')->group(function () {
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth'])->group(function () {
Route::get('/torneos', [TorneoController::class, 'index'])->name('torneos.index');
Route::post('/torneos', [TorneoController::class, 'store'])->name('torneos.store');
Route::get('/torneos/{id}', [TorneoController::class, 'show'])->name('torneos.show');    
Route::post('/torneos/{torneoId}/equipos', [EquipoController::class, 'store'])->name('equipos.store');
Route::post('/torneos/{torneoId}/generar-fixture', [PartidoController::class, 'generarFixture'])->name('partidos.generar');
Route::post('/partidos/{id}/resultado', [PartidoController::class, 'actualizarResultado'])->name('partidos.resultado');
});

require __DIR__.'/auth.php';