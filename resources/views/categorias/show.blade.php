@extends('layouts.app')

@section('title', 'Detalle de Categoría')

@section('content')
    <h1>Detalle de Categoría</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $categoria->id }}</p>
            <p><strong>Nombre:</strong> {{ $categoria->nombre }}</p>
            <p><strong>Creada:</strong> {{ $categoria->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <a href="{{ route('categorias.index') }}" class="btn btn-secondary mt-3">Volver</a>
@endsection