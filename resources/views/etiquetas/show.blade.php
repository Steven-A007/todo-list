@extends('layouts.app')

@section('title', 'Detalle de Etiqueta')

@section('content')
    <h1>Detalle de Etiqueta</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $etiqueta->id }}</p>
            <p><strong>Nombre:</strong> {{ $etiqueta->nombre }}</p>
            <p><strong>Creada:</strong> {{ $etiqueta->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <a href="{{ route('etiquetas.index') }}" class="btn btn-secondary mt-3">Volver</a>
@endsection