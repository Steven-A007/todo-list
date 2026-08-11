@extends('layouts.app')

@section('title', 'Detalle de Tarea')

@section('content')
    <h1>Detalle de Tarea</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $tarea->id }}</p>
            <p><strong>Título:</strong> {{ $tarea->titulo }}</p>
            <p><strong>Descripción:</strong> {{ $tarea->descripcion ?? 'Sin descripción' }}</p>
            <p><strong>Categoría:</strong> {{ $tarea->categoria->nombre ?? 'Sin categoría' }}</p>
            <p>
                <strong>Etiquetas:</strong>
                @forelse($tarea->etiquetas as $etiqueta)
                    <span class="badge bg-secondary">{{ $etiqueta->nombre }}</span>
                @empty
                    Sin etiquetas
                @endforelse
            </p>
            <p>
                <strong>Estado:</strong>
                @if($tarea->estado)
                    <span class="badge bg-success">Realizada</span>
                @else
                    <span class="badge bg-warning text-dark">Pendiente</span>
                @endif
            </p>
            <p><strong>Creada:</strong> {{ $tarea->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <a href="{{ route('tareas.index') }}" class="btn btn-secondary mt-3">Volver</a>
@endsection