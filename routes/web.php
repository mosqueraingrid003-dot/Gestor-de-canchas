<?php

use App\Http\Controllers\CanchaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Todas estas rutas exigen sesión iniciada
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Módulo de canchas
    Route::resource('canchas', CanchaController::class)
        ->except('show')
        ->parameters(['canchas' => 'cancha']);

    // Módulo de reservas
    Route::resource('reservas', ReservaController::class)
        ->except('show')
        ->parameters(['reservas' => 'reserva']);
});

require __DIR__.'/auth.php';