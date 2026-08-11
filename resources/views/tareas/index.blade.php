@extends('layouts.app')

@section('title', 'Tareas')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Tareas</h1>
        <a href="{{ route('tareas.create') }}" class="btn btn-primary">Nueva Tarea</a>
    </div>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Título</th>
                <th>Categoría</th>
                <th>Etiquetas</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tareas as $tarea)
                <tr>
                    <td>{{ $tarea->id }}</td>
                    <td>{{ $tarea->titulo }}</td>
                    <td>{{ $tarea->categoria->nombre ?? 'Sin categoría' }}</td>
                    <td>
                        @foreach($tarea->etiquetas as $etiqueta)
                            <span class="badge bg-secondary">{{ $etiqueta->nombre }}</span>
                        @endforeach
                    </td>
                    <td>
                        @if($tarea->estado)
                            <span class="badge bg-success">Realizada</span>
                        @else
                            <span class="badge bg-warning text-dark">Pendiente</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('tareas.show', $tarea) }}" class="btn btn-sm btn-info">Ver</a>
                        <a href="{{ route('tareas.edit', $tarea) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('tareas.destroy', $tarea) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar esta tarea?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No hay tareas registradas</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection