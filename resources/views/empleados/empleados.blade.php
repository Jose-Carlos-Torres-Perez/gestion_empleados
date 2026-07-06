
<section>
    
    <form action="/empleados" method="post">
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
       <a href="/formulario_empleado"><button id="btn_agregar_empleado">Agregar un empleado</button></a>

    </section>
<section class="tarjeta" id="emcabezado">
        <div class="elemento">
        <p>Nombres</p>
        </div>
        <div class="elemento">
        <p>Apellidos</p>
        </div>
        <div class="elemento">
        <p>Fecha de ingreso</p>
        </div>
        <div class="elemento">
        <p>Salario</p>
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
    @foreach($empleados as $empleado)
    @if($cargo_id==$empleado['cargo_id'])
   <section class="tarjeta" >
    <div class="elemento">
    <p>{{ $empleado['nombres']}}</p>
    </div>
    <div class="elemento">
    <p>{{ $empleado['apellidos']}}</p>
    </div>
   <div class="elemento">
    <p>{{ $empleado['fecha_ingreso']}}</p>
   </div>
   <div class="elemento">
    <p>{{ $empleado['salario']}}</p>
   </div>
   <div class="elemento">
    <p>{{ $empleado['estado']}}</p>
   </div>
   
    <div class="elemento" id="botones_crud">
   <button class="crud" id="detalle">detalle</button>
   <button class="crud" id="actualizar">actualizar</button>
   <form action="/eliminar_empleado" method="post">
    <input type="hidden" name="empleado_id" value="{{$empleado['id']}}">
   <button class="crud" id="eliminar">eliminar</button>
   </form>
    </div>
   </section>
   
   @endif
   @endforeach
     @else
    @foreach($empleados as $empleado)
   <section class="tarjeta" >
    <div class="elemento">
    <p>{{ $empleado['nombres']}}</p>
    </div>
    <div class="elemento">
    <p>{{ $empleado['apellidos']}}</p>
    </div>
   <div class="elemento">
    <p>{{ $empleado['fecha_ingreso']}}</p>
   </div>
   <div class="elemento">
    <p>{{ $empleado['salario']}}</p>
   </div>
   <div class="elemento">
    <p>{{ $empleado['estado']}}</p>
   </div>
   
    <div class="elemento" id="botones_crud">
        
   <button class="crud" id="detalle">detalle</button>
   <button class="crud" id="actualizar">actualizar</button>
   <form action="/eliminar_empleado" method="post">
    <input type="hidden" name="empleado_id" value="{{$empleado['id']}}">
   <button class="crud" id="eliminar">eliminar</button>
   </form>
    </div>
   </section>
   @endforeach
    @endif
     @else
    @foreach($empleados as $empleado)
   <section class="tarjeta" >
    <div class="elemento">
    <p>{{ $empleado['nombres']}}</p>
    </div>
    <div class="elemento">
    <p>{{ $empleado['apellidos']}}</p>
    </div>
   <div class="elemento">
    <p>{{ $empleado['fecha_ingreso']}}</p>
   </div>
   <div class="elemento">
    <p>{{ $empleado['salario']}}</p>
   </div>
   <div class="elemento">
    <p>{{ $empleado['estado']}}</p>
   </div>
   
    <div class="elemento" id="botones_crud">
   <button class="crud" id="detalle">detalle</button>
   <button class="crud" id="actualizar">actualizar</button>
   <form action="/eliminar_empleado" method="post">
    <input type="hidden" name="empleado_id" value="{{$empleado['id']}}">
   <button class="crud" id="eliminar">eliminar</button>
   </form>
    </div>
   </section>
   @endforeach
    
     @endif
    

    
    </section>
    @if(isset($mensaje))
        <h1>hdhdhdhdh</h1>
    @endif
   