<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/crear_funcion" method="post">
         @csrf
<select name="cargo_id" id="">
@foreach($cargos as $cargo)
<option value="{{$cargo['id']}}">{{$cargo['nombre_cargo']}}</option>
@endforeach
</select>
    <input type="text" name="descripcion_funcion" placeholder="descripcion de la funcion ">
<select name="estado" id="">
    <option value="" selected disabled>seleccione un estado</option>
    <option value="activo">Activo</option>
    <option value="inactivo">Inactivo</option>
</select>


<button> Crear</button>
</form>
    
</body>
</html>