
<section class="contenedor_formulario">
<form action="/crear_cargo" method="post" id="formulario_login">
    @csrf
    <div class="conjunto">
    <p class="txt_login">nombre del cargo</p>
    <input type="text" name="nombre_cargo" placeholder="nombre del cargo" class="login">
    </div>
    <div class="conjunto">
    <p class="txt_login">descripcion</p>
    <input type="text" name="descripcion" placeholder="descripcion" class="login">
    </div>
    <div class="login">
    <button type="submit" id="btn_login">Crear</button>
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