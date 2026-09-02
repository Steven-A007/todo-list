<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Etiqueta;
use Illuminate\Http\Request;

class EtiquetaController extends Controller
{
    public function index()
    {
        return response()->json(Etiqueta::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $etiqueta = Etiqueta::create($validated);

        return response()->json($etiqueta, 201);
    }

    public function show(Etiqueta $etiqueta)
    {
        return response()->json($etiqueta);
    }

    public function update(Request $request, Etiqueta $etiqueta)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $etiqueta->update($validated);

        return response()->json($etiqueta);
    }

    public function destroy(Etiqueta $etiqueta)
    {
        $etiqueta->delete();

        return response()->json(['message' => 'Etiqueta eliminada correctamente']);
    }
}