<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\CursoController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home');
}); 

Route::get('/saludo/{nombre}', function ($nombre) { 
return 'Hola ' . $nombre; 
});

Route::get('/crear-estudiante', [EstudianteController::class, 'crear']);


Route::get('/lista-estudiantes', [EstudianteController::class, 'listar']);

Route::get('/vista-estudiantes', [EstudianteController::class, 'vista']);


Route::get('/cursos', [CursoController::class, 'index']);
Route::post('/cursos', [CursoController::class, 'store']);
Route::put('/cursos/{id}', [CursoController::class, 'update']);
Route::delete('/cursos/eliminar/{id}', [CursoController::class, 'destroy']);