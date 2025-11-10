<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;

// Redirige la raíz (/) al listado de categorías
Route::get('/', function () {
    return redirect()->route('categorias.index');
});

// Rutas REST automáticas para el controlador
Route::resource('categorias', CategoriaController::class);
