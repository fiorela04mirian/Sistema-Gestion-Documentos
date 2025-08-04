@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">Responder Documento</h3>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('productos.guardarRespuesta', $producto->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label>Título del Documento Original</label>
                                <input type="text" class="form-control" value="{{ $producto->name_producto }}" disabled>
                            </div>

                            <div class="form-group">
                                <label for="detalles">Detalles de la Respuesta</label>
                                <textarea class="form-control" name="detalles" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="documento">Adjuntar Documento</label>
                                <input type="file" class="form-control" name="documento" required>
                            </div>

                            <div class="form-group">
                                <label for="fecha_limite">Fecha Límite</label>
                                <input type="date" class="form-control" name="fecha_limite" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Enviar Respuesta</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
