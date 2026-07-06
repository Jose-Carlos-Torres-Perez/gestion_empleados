<section class="contenedor_formulario">
<form action="/datos" method="post" id="formulario_login">
    @csrf
    <div class="conjunto">
    <p class="txt_login">Email</p>
    <input type="text" name="email" placeholder="email" class="login">
    </div>
    <div class="conjunto">
    <p class="txt_login">Password</p>
    <input type="text" name="password" placeholder="password" class="login">
    </div>
    <div class="login">
    <button type="submit" id="btn_login">Entrar</button>
    <div class="prueva">
    <a href="/registro">¿es la primera vez que ingresa? por favor registrate</a>
    </div>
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