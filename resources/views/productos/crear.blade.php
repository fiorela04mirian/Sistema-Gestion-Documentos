@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">Subir Documento</h3>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="categoria">Categoría</label>
                                <input type="text" class="form-control" name="categoria" required>
                            </div>

                            <div class="form-group">
                                <label for="name_producto">Título</label>
                                <input type="text" class="form-control" name="name_producto" required>
                            </div>

                            <div class="form-group">
                                <label for="detalles">Detalles</label>
                                <textarea class="form-control" name="detalles" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="fecha_limite">Fecha Límite</label>
                                <input type="date" class="form-control" name="fecha_limite" required>
                            </div>

                            <div class="form-group">
                                <label for="destinatario">Destinatario</label>
                                <input type="text" class="form-control" name="destinatario" required>
                            </div>

                            <div class="form-group">
                                <label for="documento">Adjuntar Documento</label>
                                <input type="file" class="form-control" name="documento" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Guardar Documento</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
