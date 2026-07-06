<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/vista_general.css') }}">
</head>
<body>
 <section>
        @include('complementos.encabezado')
        </section>

    <section id="contenedor_datos">
        <section id="elemento">
    <a href="/empleados" class="principal"><div>empleado</div></a> 
    <a href="/cargos" class="principal"><div>cargos</div></a>
    <a href="/funciones_cargo" class="principal"><div>funciones cargos</div></a>
    </section>
    </section>
        

    <section contenido>
        @include('complementos.pie_pagina')
</section>

</body>
</html>