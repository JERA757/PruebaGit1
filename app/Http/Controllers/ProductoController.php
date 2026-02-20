<?php

namespace App\Http\Controllers;

// Se importa el Modelo de la tabla para el controlador en cuestión: 
use App\Http\Models\Producto; 

use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // Gestiona la consulta con los datos: 
    public function index(){

        // Obtiene todos los productos de la BD:
        $productos = Producto::all();

        // Retorna la vista: 
        return view('productos.index', compact('productos'));
    }
}
