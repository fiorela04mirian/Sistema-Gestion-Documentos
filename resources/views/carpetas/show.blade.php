@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">Archivos en Carpeta: {{ $carpeta->nombre }}</h3>
    </div>
    <div class="section-body">
        <a href="{{ route('archivos.create') }}" class="btn btn-primary mb-3">Subir Archivo</a>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Archivo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($archivos as $archivo)
                <tr>
                    <td>{{ $archivo->id }}</td>
                    <td>{{ $archivo->nombre }}</td>
                    <td>{{ $archivo->descripcion }}</td>
                    <td>
                        <a href="{{ asset('storage/' . $archivo->ruta) }}" target="_blank">Ver Archivo</a>
                    </td>
                    <td>
                        <form action="{{ route('archivos.destroy', $archivo->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No hay archivos en esta carpeta.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
