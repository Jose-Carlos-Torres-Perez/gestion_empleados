<section>
    
    <form action="/funciones_cargo" method="post">
    <select name="cargo_id">
        <option value="0">todos los cargos</option>
    @foreach ($cargos as $cargo)

    <option value="{{$cargo['id']}}">{{$cargo['nombre_cargo']}}</option>
    @endforeach
   

    
    </select>
    <button>buscar</button>
    </form>
     @if(isset($cargo_id))
    @foreach ($cargos as $cargo)
    @if($cargo['id']==$cargo_id)
    <p>{{$cargo['nombre_cargo']}}</p>
    @endif
   

    @endforeach
     @endif
</section>
 <section  id="agregar_empleado">
       <a href="/formulario_funciones"><button id="btn_agregar_empleado">Agregar una funcion</button></a>

    </section>
<section class="tarjeta" id="emcabezado">
        <div class="elemento">
        <p>Descripcion funcion</p>
        </div>
        
        <div class="elemento">
        <p>Estado</p>
        </div>
   
        <div class="elemento" >
            <p>Acciones</p>
   
         </div>

    </section>
   
    <section class="contenedor_general"> 
    @if(isset($cargo_id))
    @if($cargo_id!=0 )
    @foreach($funciones as $funcion)
    @if($cargo_id==$funcion['cargo_id'])
   <section class="tarjeta" >
    <div class="elemento">
    <p>{{ $funcion['descripcion_funcion']}}</p>
    </div>
    
   <div class="elemento">
    <p>{{ $funcion['estado']}}</p>
   </div>
   
    <div class="elemento" id="botones_crud">
   <button class="crud" id="detalle">detalle</button>
   <button class="crud" id="actualizar">actualizar</button>
   <button class="crud" id="eliminar">eliminar</button>
    </div>
   </section>
   
   @endif
   @endforeach
     @else
    @foreach($funciones as $funcion)
   <section class="tarjeta" >
    <div class="elemento">
    <p>{{ $funcion['descripcion_funcion']}}</p>
    </div>
    
   <div class="elemento">
    <p>{{ $funcion['estado']}}</p>
   </div>
   
    <div class="elemento" id="botones_crud">
   <button class="crud" id="detalle">detalle</button>
   <button class="crud" id="actualizar">actualizar</button>
   <button class="crud" id="eliminar">eliminar</button>
    </div>
   </section>
   @endforeach
    @endif
     @else
    @foreach($funciones as $funcion)
   <section class="tarjeta" >
    <div class="elemento">
    <p>{{ $funcion['descripcion_funcion']}}</p>
    </div>
    
   <div class="elemento">
    <p>{{ $funcion['estado']}}</p>
   </div>
   
    <div class="elemento" id="botones_crud">
   <button class="crud" id="detalle">detalle</button>
   <button class="crud" id="actualizar">actualizar</button>
   <button class="crud" id="eliminar">eliminar</button>
    </div>
   </section>
   @endforeach
    
     @endif
    

    
    </section>