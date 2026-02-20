<?php

// Inclusión de la clase Request: 
use Illuminate\HTTP\Request;

// Uso del controlador suma: 
use App\Http\Controllers\sumaControlador;

// Inclusión de la clase CentralOperaciones:
use App\Http\Controllers\CentralOperaciones;

// Inclusión de la clase ProductoController: 
use App\Http\Controllers\ProductoController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Agrega una nueva vista: 
Route::get('/inicio', function(){
    return view('inicio');
});

/* 
 * Siguiente ejemplo, que explica la forma en que 
 * trabaja el método POST. Pero NO ES LA FORMA 
 * CORRECTA, al ser recepción de datos se maneja 
 * es en los controladores: 
*/

/*
 * Route::get('/suma', function(){
 *   return view('suma');
 * });
*/

Route::get('/suma', [sumaControlador::class, 'index']);

// Trabaja con la instancia acá:
 Route::post('/suma', [sumaControlador::class, 'suma']); 

Route::get('/suma', [CentralOperaciones::class, 'index']);

// Trabaja con la instancia acá:
Route::post('/suma', [CentralOperaciones::class, 'suma']); 

// Llamamos la ruta para invocar las acciones: 
Route::get('/productos', [ProductoController::class, 'index']);