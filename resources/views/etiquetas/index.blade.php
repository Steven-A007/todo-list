@extends('layouts.app')

@section('title', 'Etiquetas')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Etiquetas</h1>
        <a href="{{ route('etiquetas.create') }}" class="btn btn-primary">Nueva Etiqueta</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($etiquetas as $etiqueta)
                <tr>
                    <td>{{ $etiqueta->id }}</td>
                    <td>{{ $etiqueta->nombre }}</td>
                    <td>
                        <a href="{{ route('etiquetas.show', $etiqueta) }}" class="btn btn-sm btn-info">Ver</a>
                        <a href="{{ route('etiquetas.edit', $etiqueta) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('etiquetas.destroy', $etiqueta) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar esta etiqueta?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No hay etiquetas registradas</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection