@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">Subir Archivo</h3>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Formulario -->
                        <form action="{{ route('archivos.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Campo Oculto para pasar carpeta_id -->
                            <input type="hidden" name="carpeta_id" value="{{ $carpeta->id }}">

                            <!-- Selección del archivo -->
                            <div class="form-group">
                                <label for="archivo">Seleccionar Archivo</label>
                                <input type="file" class="form-control" name="archivo" required>
                            </div>

                            <!-- Descripción -->
                            <div class="form-group">
                                <label for="descripcion">Descripción</label>
                                <textarea class="form-control" name="descripcion"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Subir Archivo</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
