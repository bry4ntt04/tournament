<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClienteController;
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

// Rutas del administrador
Route::middleware(['auth', 'rol:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/torneos', [TorneoController::class, 'store'])->name('torneos.store');
    Route::post('/torneos/{torneoId}/equipos', [EquipoController::class, 'store'])->name('equipos.store');
    Route::post('/torneos/{torneoId}/generar-fixture', [PartidoController::class, 'generarFixture'])->name('partidos.generar');
    Route::post('/partidos/{id}/resultado', [PartidoController::class, 'actualizarResultado'])->name('partidos.resultado');
});

// Rutas del cliente
Route::middleware(['auth', 'rol:cliente'])->prefix('cliente')->name('cliente.')->group(function () {
    Route::get('/dashboard', [ClienteController::class, 'dashboard'])->name('dashboard');
    Route::post('/torneos/{torneoId}/inscribir', [ClienteController::class, 'inscribir'])->name('inscribir');
    Route::get('/mis-inscripciones', [ClienteController::class, 'misInscripciones'])->name('inscripciones');
    Route::delete('/inscripciones/{equipoId}', [ClienteController::class, 'cancelarInscripcion'])->name('cancelar');
});

// Rutas para cualquier usuario con sesión
Route::middleware('auth')->group(function () {
    Route::get('/torneos/{id}', [TorneoController::class, 'show'])->name('torneos.show');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';