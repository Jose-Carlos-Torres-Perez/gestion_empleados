<?php

namespace App\Http\Controllers;

use Carbon\Traits\ToStringFormat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

use function Laravel\Prompts\alert;

class EmpleadoController extends Controller
{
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
    $llave=Session('token');
    $cargos=Http::withToken($llave)->acceptJson()->get('http://localhost:8000/api/cargos');

    $llave=session('token');
    $cargo_id=$request->cargo_id;
    $nombres=$request->nombres;
    $apellidos=$request->apellidos;
    $fecha_nacimiento=$request->fecha_nacimiento;
    $fecha_ingreso=$request->fecha_ingreso;
    $salario=$request->salario;
    $estado=$request->estado;
    $respuesta=http::withToken($llave)->acceptJson()->post('http://localhost:8000/api/empleados',['cargo_id'=>$cargo_id,
    'nombres'=>$nombres,
    'apellidos'=>$apellidos,
    'fecha_nacimiento'=>$fecha_nacimiento,
    'fecha_ingreso'=>$fecha_ingreso,
    'salario'=>$salario,
    'estado'=>$estado]);
    
    if($respuesta->status()){
        
        
        $data=$respuesta->json();
    if($data['status']!=201){
        
        return view('empleados/crear',['data'=>$data,'cargos'=>$cargos->json()]);
    }
    return view('empleados/index',['cargos'=>$cargos]);
    }
}
public function eliminar_empleado(Request $request){
    $llave=session('token');
    $empleado_id=$request->empleado_id;
    
    
    $cargos=Http::withToken($llave)->acceptJson()->get('http://localhost:8000/api/cargos');
    $empleados=Http::withToken($llave)->acceptJson()->get('http://localhost:8000/api/empleados');
    
    $endpoint='http://localhost:8000/api/empleados/'.$empleado_id;
    http::withToken($llave)->delete($endpoint);
   
    
        
        return view('empleados/index',['cargos'=>$cargos->json(),'empleados'=>$empleados->json()]);
    

    
   

}
}
