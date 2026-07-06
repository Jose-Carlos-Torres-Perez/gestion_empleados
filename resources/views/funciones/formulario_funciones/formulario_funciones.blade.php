<section  class="contenedor_formulario">
<form action="/crear_funcion" method="post" >

<div class="contenedor_elementos">
<div>
 <div class="txt_login">cargo</div>  
<select name="cargo_id" class="login" id="combobox_cargo">
<option value="" selected disabled>seleccione un cargo</option>
@foreach ($cargos as $cargo)
<option value="{{$cargo['id']}}" > {{$cargo['nombre_cargo']}}</option>
@endforeach
</select>
</div>
</div>

<div class="contenedor_elementos">
    <div>
<div class="txt_login">Descripcion de la funcion</div> 
<input type="text" name="descripcion_funcion" placeholder="descripcion de la funcion" class="login">
</div>
</div>

<div class="contenedor_elementos">

<div class="conjunto">
    <div class="txt_login" id="txt">Estado</div> 
<select name="estado"  id="combobox_estado" class="fechas">
    <option value="" selected disabled>Estado </option>
    <option value="activo">Activo</option>
    <option value="inactivo">Inactivo</option>
</select>
</div>
</div>
<div class="login" id="btn">
<button id="btn_login">crear</button>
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