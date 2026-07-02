<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/crear_empleado.css')}}">
</head>
<body>
<section  class="contenedor_formulario">
<form action="/crear_empleado" method="post">

<select name="cargo_id" class="login">
<option value="" selected disabled>seleccione un cargo</option>
@foreach ($cargos as $cargo)

<option value="{{$cargo['id']}}" > {{$cargo['nombre_cargo']}}</option>
@endforeach
</select>
<input type="text" name="nombres" placeholder="nombres" class="login">
<input type="text" name="apellidos" placeholder="apellidos" class="login">
<input type="date" name="fecha_nacimiento" class="login">
<input type="date" name="fecha_ingreso" class="login">
<input type="number" name="salario" step="1000" min="0" max="1000000" placeholder="salario" class="login">
<select name="estado" class="login">
    <option value="" selected disabled>Estado </option>
    <option value="activo">Activo</option>
    <option value="inactivo">Inactivo</option>
</select>
<button>crear</button>


</form>
</section>
</body>
</html>