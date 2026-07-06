<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class FuncionesController extends Controller
{
public function formulario_funciones(){
    $llave=Session('token');

    $respuesta=Http::withToken($llave)->acceptJson()->get('http://localhost:8000/api/cargos');
   
    return view('funciones/crear',['cargos'=>$respuesta->json()]);

    }

public function crear_funcion(Request $request){
    $llave=Session('token');
    $cargos=Http::withToken($llave)->acceptJson()->get('http://localhost:8000/api/cargos');
    $cargo_id=$request->cargo_id;
    $descripcion=$request->descripcion_funcion;
    $estado=$request->estado;
    

    $respuesta=http::withToken($llave)->acceptJson()->post('http://localhost:8000/api/funcionescargos',
    [
    'cargo_id'=>$cargo_id,
    'descripcion_funcion'=>$descripcion,
    'estado'=>$estado,
    
    ]);

    if($respuesta->status()){
        
        $data=$respuesta->json();
        
   
    return view('funciones/crear',['data'=>$data,'cargos'=>$cargos->json()]);

    }
    
    return view('funciones/index',['cargos'=>$cargos->json()]);
}

public function mostrar_funciones(Request $request){
    $cargo_id=$request->cargo_id;
    $llave=Session('token');
    $cargos=Http::withToken($llave)->acceptJson()->get('http://localhost:8000/api/cargos');
    $respuesta=http::withToken($llave)->get('http://localhost:8000/api/funcionescargos');
    
    return view('funciones/index',['funciones'=>$respuesta->json(),'cargos'=>$cargos->json(),'cargo_id'=>$cargo_id]);
}


}
