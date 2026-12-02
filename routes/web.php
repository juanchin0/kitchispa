<?php

use App\Http\Controllers\AcercaController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Páginas públicas del sitio (rutas nombradas: en las vistas se usa route('nombre'))
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('catalogo', [CatalogoController::class, 'index'])->name('catalogo');
Route::get('acerca-de', [AcercaController::class, 'index'])->name('acerca');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
