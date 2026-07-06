<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class CargoController extends Controller
{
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
        $data=$respuesta->json();
        return view('cargos/create',['data'=>$data]);
    }
    $respuesta=Http::withToken($llave)->acceptJson()->post('http://localhost:8000/api/cargos',[
        'nombre_cargo'=>$nombre_cargo,
        'descripcion'=>$descripcion
        ]);
        $cargos=Http::withToken($llave)->acceptJson()->get('http://localhost:8000/api/cargos');
        
        
        return view('cargos/index',['cargos'=>$cargos->json()]);
}
public function mostrar_cargos(){
    $llave=Session('token');
    $respuesta=Http::withToken($llave)->acceptJson()->get('http://localhost:8000/api/cargos');
    return view('cargos/index',['cargos'=>$respuesta->json()]);
}
}
