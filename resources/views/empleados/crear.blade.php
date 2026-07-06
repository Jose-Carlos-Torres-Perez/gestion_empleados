<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/crear_empleado.css')}}">
</head>
<body>
 <section id="contenido">

    <section>
        @include('complementos.encabezado')
        </section>

<section id="contenedor_datos">
@include('empleados.formulario_empleado.crear_empleado')
</section>
        

<section contenido>
@include('complementos.pie_pagina')
</section>
</body>
</html>