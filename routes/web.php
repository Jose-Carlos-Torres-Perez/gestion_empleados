<?php

use App\Http\Controllers\CargoController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\FuncionesController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Monolog\Handler\RotatingFileHandler;

Route::get('/', function () {
    return view('login');
});
Route::get('/formulario_inicio',[UserController::class,'formulario_inicio']);
Route::get('/registro',[UserController::class,'formulario_registro']);
Route::post('/register',[UserController::class,'register']);

Route::post('/datos',[EmpleadoController::class,'datos']);
Route::get('/formulario_empleado',[EmpleadoController::class,'formulario_empleado']);
Route::post('/crear_empleado',[EmpleadoController::class,'crear_empleado']);
Route::match(['get','post'],'/empleados',[EmpleadoController::class,'mostrar_empleados']);
Route::post('/eliminar_empleado',[EmpleadoController::class,'eliminar_empleado']);



Route::get('/formulario_funciones',[FuncionesController::class,'formulario_funciones']);
Route::post('/crear_funcion',[FuncionesController::class,'crear_funcion']);
Route::match(['get','post'],'/funciones_cargo',[FuncionesController::class,'mostrar_funciones']);

Route::get('/formulario_cargo',[CargoController::class,'formulario_cargo']);
Route::post('/crear_cargo',[CargoController::class,'crear_cargo']);
Route::get('/cargos',[CargoController::class,'mostrar_cargos']);
