<?php

use App\Http\Controllers\AutorController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\SancionController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    // 1. Ruta principal y dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('inicio');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Libros
    Route::get('/libros/create', [LibroController::class, 'create'])->name('libros.create');
    Route::get('/libros', [LibroController::class, 'index'])->name('libros.index');
    Route::post('/libros', [LibroController::class, 'store'])->name('libros.store');
    Route::get('/libros/{id}/edit', [LibroController::class, 'edit'])->name('libros.edit');
    Route::put('/libros/{id}', [LibroController::class, 'update'])->name('libros.update');
    Route::delete('/libros/{id}', [LibroController::class, 'destroy'])->name('libros.destroy');

    // Préstamos
    Route::get('/prestamos', [PrestamoController::class, 'index'])->name('prestamos.index');
    Route::get('/prestamos/crear', [PrestamoController::class, 'create'])->name('prestamos.create');
    Route::post('/prestamos', [PrestamoController::class, 'store'])->name('prestamos.store');
    Route::get('/prestamos/{id}/edit', [PrestamoController::class, 'edit'])->name('prestamos.edit');
    Route::put('/prestamos/{id}', [PrestamoController::class, 'update'])->name('prestamos.update');
    Route::delete('/prestamos/{id}', [PrestamoController::class, 'destroy'])->name('prestamos.destroy');

    // Categorías
    Route::get('/categorias/create', [CategoriaController::class, 'create'])->name('categorias.create');
    Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
    Route::get('/categorias/{id}/edit', [CategoriaController::class, 'edit'])->name('categorias.edit');
    Route::put('/categorias/{id}', [CategoriaController::class, 'update'])->name('categorias.update');
    Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');

    // Autores
    Route::get('/autores/create', [AutorController::class, 'create'])->name('autores.create');
    Route::get('/autores', [AutorController::class, 'index'])->name('autores.index');
    Route::post('/autores', [AutorController::class, 'store'])->name('autores.store');
    Route::get('/autores/{id}/edit', [AutorController::class, 'edit'])->name('autores.edit');
    Route::put('/autores/{id}', [AutorController::class, 'update'])->name('autores.update');
    Route::delete('/autores/{id}', [AutorController::class, 'destroy'])->name('autores.destroy');

    // Usuarios
    Route::get('/usuarios/create', [UsuarioController::class, 'create'])->name('usuarios.create');
    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
    Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/{id}/edit', [UsuarioController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');

    // Devoluciones
    Route::get('/devoluciones/create', [DevolucionController::class, 'create'])->name('devoluciones.create');
    Route::get('/devoluciones', [DevolucionController::class, 'index'])->name('devoluciones.index');
    Route::post('/devoluciones', [DevolucionController::class, 'store'])->name('devoluciones.store');
    Route::get('/devoluciones/{id}/edit', [DevolucionController::class, 'edit'])->name('devoluciones.edit');
    Route::put('/devoluciones/{id}', [DevolucionController::class, 'update'])->name('devoluciones.update');
    Route::delete('/devoluciones/{id}', [DevolucionController::class, 'destroy'])->name('devoluciones.destroy');

    // Sanciones
    Route::get('/sanciones/create', [SancionController::class, 'create'])->name('sanciones.create');
    Route::get('/sanciones', [SancionController::class, 'index'])->name('sanciones.index');
    Route::post('/sanciones', [SancionController::class, 'store'])->name('sanciones.store');
    Route::get('/sanciones/{id}/edit', [SancionController::class, 'edit'])->name('sanciones.edit');
    Route::put('/sanciones/{id}', [SancionController::class, 'update'])->name('sanciones.update');
    Route::delete('/sanciones/{id}', [SancionController::class, 'destroy'])->name('sanciones.destroy');
});