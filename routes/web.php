<?php

use Illuminate\Support\Facades\Route;

// Controladores
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ArchivoController;
use App\Http\Controllers\CarpetaController;

// Página de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// Página de inicio
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Autenticación
Auth::routes();

// Grupo de rutas protegidas
Route::group(['middleware' => ['auth']], function () {
    // Rutas de gestión
    Route::resource('roles', RolController::class);
    Route::resource('usuarios', UsuarioController::class);
    Route::resource('blogs', BlogController::class);

    // Módulo de Archivos y Carpetas
    Route::resource('archivos', ArchivoController::class);
    Route::resource('carpetas', CarpetaController::class);
});
