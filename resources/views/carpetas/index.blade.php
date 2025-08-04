@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">Gestión de Carpetas</h3>
    </div>
    <div class="section-body">
        <a href="{{ route('carpetas.create') }}" class="btn btn-primary mb-3">Crear Carpeta</a>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($carpetas as $carpeta)
                <tr>
                    <td>{{ $carpeta->id }}</td>
                    <td>{{ $carpeta->nombre }}</td>
                    <td>{{ $carpeta->descripcion }}</td>
                    <td>
                        <a href="{{ route('carpetas.show', $carpeta->id) }}" class="btn btn-info">Ver Archivos</a>
                        
                        <a href="{{ route('carpetas.edit', $carpeta->id) }}" class="btn btn-info">Editar</a>
                        <form action="{{ route('carpetas.destroy', $carpeta->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
