<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    // Mostrar todas las categorías
    public function index()
    {
        $categorias = Categoria::all();
        return view('categorias.index', compact('categorias'));
    }

    // Mostrar una categoría concreta
    public function show($id)
    {
        $categoria = Categoria::findOrFail($id);
        return view('categorias.show', compact('categoria'));
    }

    // Guardar nueva categoría
    public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required|unique:categorias',
        'descripcion' => 'nullable|string',
        'estado' => 'required|boolean',
        'prioridad' => 'required|integer|min:1|max:5'
    ]);

    Categoria::create([
        'nombre' => $request->nombre,
        'descripcion' => $request->descripcion,
        'estado' => $request->estado,
        'prioridad' => $request->prioridad
    ]);

    return redirect()->route('categorias.index');
  }
}
