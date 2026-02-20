<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suma de dos números</title>
</head>
<body>
    
  <h2>Suma de dos números</h2> 
  
  <form action="/suma" method="post">

    <!--Constante de información encriptada: -->
    @csrf

    <label for="numero1">Número 1:</label> 
    <input type="number" name="numero1" id="numero1" requeried>
    <br>
    
    <label for="numero2">Número 2:</label> 
    <input type="number" name="numero2" id="numero2" requeried>
    <br>

    <button type="submit">Sumar</button>
  </form>

  @if (isset ($resultado)) 
   <h3>El resultado de la suma es: {{$resultado}}</h3>
  @endif
  
</body>
</html>