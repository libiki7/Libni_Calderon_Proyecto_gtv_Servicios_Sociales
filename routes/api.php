<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ServivieController;


// Rutas de API para Aseguradoras
Route::apiResource('servicios', ServivieController::class);