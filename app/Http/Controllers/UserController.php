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

    

    public function formulario_registro()
    {
        return view('registro');
    }
    public function register(Request $request)
    {
         
    $nombre=$request->nombre;
    $email=$request->email;
    $password=$request->password;
    $respuesta=Http::post('http://localhost:8000/api/users',['name'=>$nombre,'email'=>$email,'password'=>$password]);
    
    if($respuesta->status()){
        
        $data=$respuesta->json();
        
        if($data['status']!=201){
            
        return view('registro',['data'=>$data]);
        }
        else{
            return view('login');
        }
    }
        
    }

    }



