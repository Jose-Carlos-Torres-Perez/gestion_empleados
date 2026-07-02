<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/formulario.css')}}">
</head>
<body>
<section class="contenedor_formulario">
<form action="/datos" method="post" id="formulario_login">
    @csrf
    <div>
    <p class="txt_login">Email</p>
    <input type="text" name="email" placeholder="email" class="login">
    </div>
    <div>
    <p class="txt_login">Password</p>
    <input type="text" name="password" placeholder="password" class="login">
    </div>
    <div class="login">
    <button type="submit" id="btn_login">Entrar</button>
    </div>
</form>

@if(isset($data))
    @if(!empty($data))
    <div id="mensaje_confirmacion">
        <p class="txt_login">{{ ($data['message']?? '') }}</p>
            
        </div>
    
   @endif
        
    
    
    
    
@endif
</section>

</body>
</html>