<?php

use App\Http\Controllers\CanchaController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Mockery\Generator\Parameter;

Route::get('/', function () {
    return redirect()->route('canchas.index');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('canchas', CanchaController::class)
        ->except('show')
        ->Parameters(['canchas' => 'cancha']);

    Route::resource('reservas', ReservaController::class)
        ->except('show')
        ->Parameters(['reservas' => 'reserva']);
});

require __DIR__.'/auth.php';
