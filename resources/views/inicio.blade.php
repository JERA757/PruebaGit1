<!-- Extensión de la plantilla, mediante la siguiente instrucción: -->
 @extends('layouts.app')

 <!-- 
   Colocamos otra instrucción blade para definir la sección
   (tanto su inicio como su fin de bloque): 
 -->
  @section('content')
    ¡Una calurosa bienvenida a esta página!
    <br>
    Esta es una prueba en PHP más Laravel. 
  @endsection
