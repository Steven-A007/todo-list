@extends('layouts.app')

@section('title', 'Editar Tarea')

@section('content')
    <h1>Editar Tarea</h1>

    <form action="{{ route('tareas.update', $tarea) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" name="titulo" id="titulo" class="form-control @error('titulo') is-invalid @enderror" value="{{ old('titulo', $tarea->titulo) }}">
            @error('titulo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="3">{{ old('descripcion', $tarea->descripcion) }}</textarea>
            @error('descripcion')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="categoria_id" class="form-label">Categoría</label>
            <select name="categoria_id" id="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror">
                <option value="">-- Selecciona una categoría --</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}" {{ old('categoria_id', $tarea->categoria_id) == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Etiquetas</label>
            @php
                $tareaEtiquetas = old('etiquetas', $tarea->etiquetas->pluck('id')->toArray());
            @endphp
            <div class="@error('etiquetas') is-invalid @enderror">
                @foreach($etiquetas as $etiqueta)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="etiquetas[]" value="{{ $etiqueta->id }}" id="etiqueta{{ $etiqueta->id }}"
                            {{ in_array($etiqueta->id, $tareaEtiquetas) ? 'checked' : '' }}>
                        <label class="form-check-label" for="etiqueta{{ $etiqueta->id }}">{{ $etiqueta->nombre }}</label>
                    </div>
                @endforeach
            </div>
            @error('etiquetas')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="estado" id="estado" class="form-check-input" {{ old('estado', $tarea->estado) ? 'checked' : '' }}>
            <label for="estado" class="form-check-label">Tarea ya realizada</label>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('tareas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection