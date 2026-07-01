<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/crear_cargo" method="post">

    <input type="text" name="nombre_cargo">
    <input type="text" name="descripcion">
    <button>crear</button>   
    @if(isset($mensaje))
    <p>{{$mensaje['message']}}</p> 
    @endif
    </form>
    
</body>
</html>