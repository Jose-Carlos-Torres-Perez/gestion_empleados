<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Monolog\Handler\RotatingFileHandler;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/formulario_inicio',[UserController::class,'formulario_inicio']);

Route::post('/datos',[UserController::class,'datos']);

Route::get('/formulario_empleado',[UserController::class,'formulario_empleado']);
Route::post('/crear_empleado',[UserController::class,'crear_empleado']);
Route::match(['get','post'],'/empleados',[UserController::class,'mostrar_empleados']);


Route::get('/formulario_funciones',[UserController::class,'formulario_funciones']);
Route::post('/crear_funcion',[UserController::class,'crear_funcion']);

Route::get('/formulario_cargo',[UserController::class,'formulario_cargo']);

Route::post('/crear_cargo',[UserController::class,'crear_cargo']);
Route::get('/cargos',[UserController::class,'mostrar_cargos']);
