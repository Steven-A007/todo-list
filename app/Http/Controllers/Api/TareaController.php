<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tarea;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    public function index()
    {
        $tareas = Tarea::with('categoria', 'etiquetas')->get();
        return response()->json($tareas);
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

        $validated['estado'] = $request->boolean('estado');

        $tarea = Tarea::create($validated);
        $tarea->etiquetas()->sync($request->etiquetas);
        $tarea->load('categoria', 'etiquetas');

        return response()->json($tarea, 201);
    }

    public function show(Tarea $tarea)
    {
        $tarea->load('categoria', 'etiquetas');
        return response()->json($tarea);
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

        $validated['estado'] = $request->boolean('estado');

        $tarea->update($validated);
        $tarea->etiquetas()->sync($request->etiquetas);
        $tarea->load('categoria', 'etiquetas');

        return response()->json($tarea);
    }

    public function destroy(Tarea $tarea)
    {
        $tarea->delete();

        return response()->json(['message' => 'Tarea eliminada correctamente']);
    }
}