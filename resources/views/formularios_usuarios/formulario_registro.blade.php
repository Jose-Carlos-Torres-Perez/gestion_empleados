<section class="contenedor_formulario">
<form action="/register" method="post" id="formulario_login">
    @csrf

    <div class="conjunto">
    <p class="txt_login">Nombres</p>
    <input type="text" name="nombre" placeholder="Nombres" class="login">
    </div>

    <div class="conjunto">
    <p class="txt_login">Email</p>
    <input type="email" name="email" placeholder="email" class="login">
    </div>
    <div class="conjunto">
    <p class="txt_login">Password</p>
    <input type="text" name="password" placeholder="password" class="login">
    </div>
    <div class="login">
    <button type="submit" id="btn_login">registrar</button>
    </div>
</form>
</section>

@if(isset($data))
    @if(!empty($data))
    
    <div id="mensaje_confirmacion">
        <p class="txt_alerta">{{ ($data['message']?? '') }}</p>
            
        </div>
   @endif
        
@endif