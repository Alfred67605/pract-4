<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curso;

class CursoController extends Controller
{
    // Listar todos los cursos y mostrar formulario de crear o editar
    public function index(Request $request)
    {
        $cursos = Curso::all(); // Obtener todos los cursos

        $curso = null;
        if ($request->has('editar')) {
            $curso = Curso::findOrFail($request->editar); // Curso para editar
        }

        // Cargar la vista única cursos.blade.php
        return view('cursos', compact('cursos', 'curso'));
    }

    // Guardar un nuevo curso
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'descripcion' => 'required',
        ]);

        Curso::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
        ]);

        return redirect('/cursos')->with('success', 'Curso creado correctamente');
    }

    // Actualizar un curso existente
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required',
            'descripcion' => 'required',
        ]);

        $curso = Curso::findOrFail($id);
        $curso->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
        ]);

        return redirect('/cursos')->with('success', 'Curso actualizado correctamente');
    }

    // Eliminar un curso
    public function destroy($id)
    {
        $curso = Curso::findOrFail($id);
        $curso->delete();

        return redirect('/cursos')->with('success', 'Curso eliminado correctamente');
    }
}
