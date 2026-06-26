<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Aula;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::with('aula')->get();
        $aulas = Aula::all();
        return view('equipos.index', compact('equipos', 'aulas'));
    }

    public function create()
    {
        $aulas = Aula::all();
        return view('equipos.index', compact('aulas'));
    }

  public function store(Request $request)
{
    $datos = $request->validate([
        'nombre'       => 'required|string|max:255',
        'numero_serie' => 'required|string|max:255',
        'descripcion'  => 'nullable|string',
        'imagen'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'aula_id'      => 'nullable|exists:aulas,id',
    ]);

    // Removemos 'imagen' de $datos porque no es una columna de la tabla
    unset($datos['imagen']);

    // Manejo de la imagen
    if ($request->hasFile('imagen')) {
        $rutaGuardada = $request->file('imagen')->store('public/hardware');
        $datos['imagen_ruta'] = 'storage/hardware/' . basename($rutaGuardada);
    }

    Equipo::create($datos);

    return redirect()->route('equipos.index')->with('success', 'Equipo registrado correctamente.');
}
}