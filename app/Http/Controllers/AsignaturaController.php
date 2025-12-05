<?php

namespace App\Http\Controllers;

use App\Models\Asignatura;
use Illuminate\Http\Request;

class AsignaturaController extends Controller
{
    // inserta una asignatura
    public function crear(Request $request)
    {
        Asignatura::create([
            'nombre' => $request->nombre,
            'nivel'  => $request->nivel,
        ]);

        return redirect()->back();
    }

    // devuelve todas las asignaturas en JSON
    public function listar()
    {
        return response()->json(Asignatura::all());
    }

    // para la vista Blade
    public function index()
    {
        $asignaturas = Asignatura::all();
        return view('asignaturas.index', compact('asignaturas'));
    }
}
