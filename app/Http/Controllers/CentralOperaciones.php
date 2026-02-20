<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CentralOperaciones extends Controller
{
    // Aquí van las operaciones: 

    // Devuelve el resultado de la suma:
    public function index(){
        return view('/suma', ['resuelto' => null]); 
    } 

    // Efectúa la operación suma:
    public function suma(Request $requisito){

     $numero1 = $requisto->input('numero1'); 
     $numero2 = $requisto->input('numero2'); 
     $resultado = $numero1 + $numero2;

     return view('suma', ['resultado' => $resultado]); 
    }
}
