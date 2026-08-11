@extends('layouts.app')

@section('title', 'Nueva Etiqueta')

@section('content')
    <h1>Nueva Etiqueta</h1>

    <form action="{{ route('etiquetas.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}">
            @error('nombre')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('etiquetas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection