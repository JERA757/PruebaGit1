<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.3-alpha1/dist/css/bootstrap.min.css">
</head>
<body>
     <a href="/">Inicio</a>|
     <a href="/suma">Suma</a>|
     <a href="/productos">Productos</a>
     <br>

<!--Instrucción de blade para operar como una plantilla: -->
@yield('content') 
 <br>
 Hola soy el template 

</body>
</html>