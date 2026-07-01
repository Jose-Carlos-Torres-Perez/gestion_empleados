<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<form action="/crear_empleado" method="post">

<select name="cargo_id" id="">
<option value="" selected disabled>seleccione un cargo</option>
@foreach ($cargos as $cargo)

<option value="{{$cargo['id']}}" > {{$cargo['nombre_cargo']}}</option>
@endforeach
</select>
<input type="text" name="nombres" placeholder="nombres">
<input type="text" name="apellidos" placeholder="apellidos">
<input type="date" name="fecha_nacimiento">
<input type="date" name="fecha_ingreso">
<input type="number" name="salario" step="1000" min="0" max="1000000" placeholder="salario">
<select name="estado" id="">
    <option value="" selected disabled>Estado </option>
    <option value="activo">Activo</option>
    <option value="inactivo">Inactivo</option>
</select>
<button>crear</button>


</form>
</body>
</html>