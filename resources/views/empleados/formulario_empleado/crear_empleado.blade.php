<section  class="contenedor_formulario">
<form action="/crear_empleado" method="post" >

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
<div class="txt_login">Nombres</div> 
<input type="text" name="nombres" placeholder="nombres" class="login">
</div>
</div>

<div class="contenedor_elementos">
<div>
<div class="txt_login">Apellidos</div> 
<input type="text" name="apellidos" placeholder="apellidos" class="login">
</div>
</div>

<div class="contenedor_elementos">

<div class="conjunto">
    <div class="txt_login" id="txt">Fecha nacimiento</div> 
<input type="date" name="fecha_nacimiento" class="fechas">
</div>
<div class="conjunto">
    <div class="txt_login" id="txt">Fecha inicio</div>
<input type="date" name="fecha_ingreso"  class="fechas">
</div>

</div>


<div class="contenedor_elementos">

<div class="conjunto">
    <div class="txt_login" id="txt">Salario</div> 
<input type="number" name="salario" step="1000" min="0" max="1000000" placeholder="salario" id="salario">
</div>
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