<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;

class EstudianteController extends Controller
{
    // Método para mostrar un texto
    public function index()
    {
        return 'Listado de estudiantes';
    }

    // Método para crear un estudiante
    public function crear()
    {
        $e = new Estudiante();
        $e->nombre = 'Juan';
        $e->edad = 20;
        $e->save();
        return 'Estudiante creado';
    }

    // 🔹 Método que quieres agregar: listar estudiantes
    public function listar()
    {
        return Estudiante::all();
    }

    // Método para mostrar estudiantes en una vista Blade
    public function vista()
    {
        $estudiantes = Estudiante::all();
        return view('estudiantes', compact('estudiantes'));
    }
}
