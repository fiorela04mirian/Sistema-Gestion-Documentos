@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">Gestión de Documentos</h3>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">

                        <!-- Botón para subir documento -->
                        <div class="mb-3">
                            <a class="btn btn-success" href="{{ route('productos.create') }}">
                                <i class="fas fa-upload"></i> Subir Documento
                            </a>
                        </div>

                        <!-- Tabla de Documentos -->
                        <table class="table table-striped mt-2">
                            <thead style="background-color:#6777ef">
                                <th style="color:#fff;">Categoría</th>
                                <th style="color:#fff;">Título</th>
                                <th style="color:#fff;">Detalles</th>
                                <th style="color:#fff;">Fecha Límite</th>
                                <th style="color:#fff;">Estado</th>
                                <th style="color:#fff;">Destinatario</th>
                                <th style="color:#fff;">Documento</th>
                                <th style="color:#fff;">Acciones</th>
                                <th style="color:#fff;">Respuestas</th>
                            </thead>
                            <tbody>
                                @foreach ($productos as $producto)
                                <tr>
                                    <td>{{ $producto->categoria }}</td>
                                    <td>{{ $producto->name_producto }}</td>
                                    <td>{{ $producto->detalles }}</td>
                                    <td>{{ $producto->fecha_limite }}</td>
                                    <td>
                                        @php
                                            $dias_restantes = now()->diffInDays($producto->fecha_limite, false);
                                        @endphp
                                        <span class="badge 
                                            @if($dias_restantes <= 0) badge-danger
                                            @elseif($dias_restantes <= 5) badge-warning
                                            @else badge-success
                                            @endif">
                                            @if($dias_restantes <= 0)
                                                Vencido
                                            @elseif($dias_restantes <= 5)
                                                Por vencer
                                            @else
                                                A tiempo
                                            @endif
                                        </span>
                                    </td>
                                    <td>{{ $producto->destinatario }}</td>
                                    <td>
                                        @if ($producto->documento)
                                            <a href="{{ Storage::url($producto->documento) }}" target="_blank">Ver Documento</a>
                                        @else
                                            No disponible
                                        @endif
                                    </td>
                                    <td>
                                        <a class="btn btn-info" href="{{ route('productos.edit', $producto->id) }}">Editar</a>
                                        <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Borrar</button>
                                        </form>
                                    </td>
                                    <td>
                                        <a href="{{ route('productos.responder', $producto->id) }}" class="btn btn-primary">Responder</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Paginación -->
                        <div class="pagination justify-content-end">
                            {!! $productos->links() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
