<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class sumaControlador extends Controller
{
    // Devuelve el resultado de la suma:
    public function index(){
        return view('/suma', ['resuelto' => null]); 
    } 

    public function suma(Request $requisito){

     /*
      * Declara las variables numero1 y numero2 
      * procedentes de la vista suma.blade.php 
      * y procede con la operación: 
     */

     $numero1 = $requisto->input('numero1'); 
     $numero2 = $requisto->input('numero2'); 
     $resultado = $numero1 + $numero2;

     /*
      * imprime por pantalla: 
      * echo "El resultado de: $numero1 + $numero2 es: $resultado";
     */

     // return view('suma'); 

     // Retorna hacia la vista con un resultado procesado: 
     return view('suma', ['resultado' => $resultado]); 
    }
}
