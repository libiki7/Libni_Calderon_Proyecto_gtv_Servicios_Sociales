<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AseguradoraController;
use App\Http\Controllers\ServicioController;

// Ruta principal
Route::get('/', function () {
    return view('social.index');
});

// Rutas para Aseguradoras
//Route::get('/aseguradoras', [AseguradoraController::class, 'index'])->name('aseguradoras.index');
//Route::get('/aseguradoras/create', [AseguradoraController::class, 'create'])->name('aseguradoras.create');
//Route::post('/aseguradoras', [AseguradoraController::class, 'store'])->name('aseguradoras.store');

// Alternativa: Usar resource (genera todas las rutas CRUD automáticamente)
 Route::resource('servicio', ServicioController::class);

