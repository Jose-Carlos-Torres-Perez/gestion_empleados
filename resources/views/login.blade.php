<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="/datos" method="post">
    @csrf

    <input type="text" name="email" placeholder="email">
    <input type="text" name="password" placeholder="password">

    <button type="submit">Entrar</button>
</form>

@if(isset($data))
    @if(!empty($data))
        <h3>{{ ($data['message']?? '') }}</h3>
            
        
    
   @endif
        
    
    
    
    
@endif

</body>
</html>