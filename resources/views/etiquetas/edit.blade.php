@extends('layouts.app')

@section('title', 'Editar Etiqueta')

@section('content')
    <h1>Editar Etiqueta</h1>

    <form action="{{ route('etiquetas.update', $etiqueta) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $etiqueta->nombre) }}">
            @error('nombre')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('etiquetas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection