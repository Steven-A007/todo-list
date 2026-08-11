<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use App\Models\Categoria;
use App\Models\Etiqueta;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    public function index()
    {
        $tareas = Tarea::with('categoria', 'etiquetas')->get();
        return view('tareas.index', compact('tareas'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        $etiquetas = Etiqueta::all();
        return view('tareas.create', compact('categorias', 'etiquetas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|exists:categorias,id',
            'etiquetas' => 'required|array|min:1',
            'etiquetas.*' => 'exists:etiquetas,id',
            'estado' => 'nullable|boolean',
        ]);

        $validated['estado'] = $request->has('estado');

        $tarea = Tarea::create($validated);
        $tarea->etiquetas()->sync($request->etiquetas);

        return redirect()->route('tareas.index')->with('success', 'Tarea creada correctamente');
    }

    public function show(Tarea $tarea)
    {
        $tarea->load('categoria', 'etiquetas');
        return view('tareas.show', compact('tarea'));
    }

    public function edit(Tarea $tarea)
    {
        $categorias = Categoria::all();
        $etiquetas = Etiqueta::all();
        $tarea->load('etiquetas');
        return view('tareas.edit', compact('tarea', 'categorias', 'etiquetas'));
    }

    public function update(Request $request, Tarea $tarea)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|exists:categorias,id',
            'etiquetas' => 'required|array|min:1',
            'etiquetas.*' => 'exists:etiquetas,id',
            'estado' => 'nullable|boolean',
        ]);

        $validated['estado'] = $request->has('estado');

        $tarea->update($validated);
        $tarea->etiquetas()->sync($request->etiquetas);

        return redirect()->route('tareas.index')->with('success', 'Tarea actualizada correctamente');
    }

    public function destroy(Tarea $tarea)
    {
        $tarea->delete();

        return redirect()->route('tareas.index')->with('success', 'Tarea eliminada correctamente');
    }
}