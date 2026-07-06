    <section  id="agregar_empleado">
       <a href="/formulario_cargo"><button id="btn_agregar_empleado">Agregar un cargo</button></a>

    </section>
    <section class="tarjeta" id="emcabezado">
        <div class="elemento">
        <p>Nombre_cargos</p>
        </div>
        <div class="elemento">
        <p>descripcion</p>
        </div>   
        <div class="elemento" >
            <p>Acciones</p>
         </div>

    </section>
    <section class="contenedor_general">

    
    @foreach($cargos as $cargo)
   

   <section class="tarjeta" >
    <div class="elemento">
    <p>{{ $cargo['nombre_cargo']}}</p>
    </div>
    <div class="elemento">
    <p>{{ $cargo['descripcion']}}</p>
    </div>
   
    <div class="elemento" id="botones_crud">
   <button class="crud" id="detalle">detalle</button>
   <button class="crud" id="actualizar">actualizar</button>
   <button class="crud" id="eliminar">eliminar</button>
    </div>
   </section>

    @endforeach
    </section>