<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use SeekableIterator;

use function PHPUnit\Framework\isEmpty;

class UserController extends Controller
{
    public function  formulario_inicio(){

    return view('login');
    }

    public function datos(Request $request){
        $email=$request->email;
        $password=$request->password;

        $respuesta=Http::post('http://localhost:8000/api/sesion',['email'=>$email,'password'=>$password]);
        if($respuesta->successful()){
             $data=$respuesta->json();
            if($data['status']!=200){
            return view('login',['data'=>$data]);
            }
            else{
                session(['token'=>$data['token']]);
                return view('/index');
            }
             
        }
        

    }

    public function mostrar_empleados( Request $request){
    $cargo_id=$request->cargo_id;
    $llave=session('token');

    $empleados=Http::withToken($llave)->acceptJson()->get('http://localhost:8000/api/empleados');
    $cargos=Http::withToken($llave)->acceptJson()->get('http://localhost:8000/api/cargos');

    
    return view('empleados/index',['empleados'=>$empleados->json(),'cargos'=>$cargos->json(),'cargo_id'=>$cargo_id]);
    }

    public function formulario_empleado(){
    $llave=Session('token');

    $respuesta=Http::withToken($llave)->acceptJson()->get('http://localhost:8000/api/cargos');
   
    return view('empleados/crear',['cargos'=>$respuesta->json()]);
    
    
    }

    public function crear_empleado(Request $request){
    $llave=session('token');
    $cargo_id=$request->cargo_id;
    $nombres=$request->nombres;
    $apellidos=$request->apellidos;
    $fecha_nacimiento=$request->fecha_nacimiento;
    $fecha_ingreso=$request->fecha_ingreso;
    $salario=$request->salario;
    $estado=$request->estado;
    http::withToken($llave)->acceptJson()->post('http://localhost:8000/api/empleados',['cargo_id'=>$cargo_id,
    'nombres'=>$nombres,
    'apellidos'=>$apellidos,
    'fecha_nacimiento'=>$fecha_nacimiento,
    'fecha_ingreso'=>$fecha_ingreso,
    'salario'=>$salario,
    'estado'=>$estado]);

    return view('empleados/index');
}

    public function formulario_funciones(){
    $llave=Session('token');

    $respuesta=http::withToken($llave)->acceptJson()->get('http://localhost:8000/api/cargos');
   
    return view('funciones/crear',['cargos'=>$respuesta->json()]);

    }

public function crear_funcion(Request $request){
    $llave=Session('token');
    $cargo_id=$request->cargo_id;
    $descripcion=$request->descripcion_funcion;
    $estado=$request->estado;
    

    $respuesta=http::withToken($llave)->acceptJson()->post('http://localhost:8000/api/funcionescargos',
    [
    'cargo_id'=>$cargo_id,
    'descripcion_funcion'=>$descripcion,
    'estado'=>$estado,
    
    ]
    );
    return view('funciones/index');
}

public function formulario_cargo(){
    return view('cargos/create');
}
public function crear_cargo(Request $request){
    $llave=Session('token');
    
    $nombre_cargo=$request->nombre_cargo;
    $descripcion=$request->descripcion;
    if(empty($nombre_cargo)||empty($descripcion)){
        $respuesta=Http::withToken($llave)->acceptJson()->post('http://localhost:8000/api/cargos',[
        'nombre_cargo'=>$nombre_cargo,
        'descripcion'=>$descripcion
        ]);
        return view('cargos/create',['mensaje'=>$respuesta->json()]);
    }
    $respuesta=Http::withToken($llave)->acceptJson()->post('http://localhost:8000/api/cargos',[
        'nombre_cargo'=>$nombre_cargo,
        'descripcion'=>$descripcion
        ]);
        
        return view('cargos/index');
}
public function mostrar_cargos(){
    $llave=Session('token');
    $respuesta=Http::withToken($llave)->acceptJson()->get('http://localhost:8000/api/cargos');
    return view('cargos/index',['cargos'=>$respuesta->json()]);
}



}