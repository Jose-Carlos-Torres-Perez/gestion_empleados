<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     
     <link rel="stylesheet" href="{{ asset('css/empleados.css') }}">
</head>
<body>
    <header>
    @include ('complementos.header')
    </header>
    
@include ('empleados.empleados')

<footer>

</footer>
</body>
</html>