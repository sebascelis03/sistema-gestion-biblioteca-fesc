<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\SocioController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\ReporteController;

// RUTA PRINCIPAL
Route::get('/', function () {
    // Redirige a la página principal del listado de libros
    return redirect()->route('libros.index');
})->name('home');

// MÓDULOS CRUD (Recursos)
// Se define la ruta de recurso para cada controlador.
Route::resource('libros', LibroController::class);
Route::resource('socios', SocioController::class);
Route::resource('prestamos', PrestamoController::class);

// RUTA ESPECIAL: Devolución de Préstamo (necesaria para la lógica de negocio de multa)
// Usa el método PUT y llama al método 'devolver' en PrestamoController.
Route::put('prestamos/{prestamo}/devolver', [PrestamoController::class, 'devolver'])->name('prestamos.devolver');

// REPORTES (Criterio Único: Reporte de libros más prestados)
Route::get('reportes/mas-prestados', [ReporteController::class, 'librosMasPrestados'])->name('reportes.mas_prestados');