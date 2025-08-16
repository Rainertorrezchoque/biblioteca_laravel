<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActivityController; // Se agregó la importación del nuevo controlador
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Rutas de perfil protegidas
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rutas para la gestión de usuarios
    // Estas rutas solo serán accesibles si el usuario está autenticado.
    // La verificación de que sea un 'admin' se hará en el controlador.
    Route::resource('users', UserController::class);
    
    // Rutas para la gestión de libros
    Route::resource('books', BookController::class);

    // Rutas para la gestión de préstamos
    Route::resource('loans', LoanController::class);
    Route::post('loans/{loan}/return', [LoanController::class, 'returnLoan'])->name('loans.return');

    // Rutas para la gestión de actividades
    Route::get('activities', [ActivityController::class, 'index'])->name('activities.index');
});

require __DIR__.'/auth.php';
