@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">Dashboard</h3>
    </div>
    <div class="section-body">
        <div class="row">

            <!-- Usuarios -->
            <div class="col-md-4 col-xl-4">
                <div class="card bg-c-blue order-card">
                    <div class="card-block">
                        <h5>Usuarios</h5>
                        @php
                        use App\Models\User;
                        $cant_usuarios = User::count();
                        @endphp
                        <h2 class="text-right"><i class="fa fa-users f-left"></i><span>{{$cant_usuarios}}</span></h2>
                        <p class="m-b-0 text-right"><a href="/usuarios" class="text-white">Ver más</a></p>
                    </div>
                </div>
            </div>

            <!-- Roles -->
            <div class="col-md-4 col-xl-4">
                <div class="card bg-c-green order-card">
                    <div class="card-block">
                        <h5>Roles</h5>
                        @php
                        use Spatie\Permission\Models\Role;
                        $cant_roles = Role::count();
                        @endphp
                        <h2 class="text-right"><i class="fa fa-user-lock f-left"></i><span>{{$cant_roles}}</span></h2>
                        <p class="m-b-0 text-right"><a href="/roles" class="text-white">Ver más</a></p>
                    </div>
                </div>
            </div>

            <!-- Blogs -->
            <div class="col-md-4 col-xl-4">
                <div class="card bg-c-pink order-card">
                    <div class="card-block">
                        <h5>Blogs</h5>
                        @php
                        use App\Models\Blog;
                        $cant_blogs = Blog::count();
                        @endphp
                        <h2 class="text-right"><i class="fa fa-blog f-left"></i><span>{{$cant_blogs}}</span></h2>
                        <p class="m-b-0 text-right"><a href="/blogs" class="text-white">Ver más</a></p>
                    </div>
                </div>
            </div>

            <!-- Archivos -->
            <div class="col-md-4 col-xl-4">
                <div class="card bg-c-blue order-card">
                    <div class="card-block">
                        <h5>Gestión de Archivos</h5>
                        @php
                        use App\Models\Archivo;
                        $cant_archivos = Archivo::count(); // Contar la cantidad de archivos
                        @endphp
                        <h2 class="text-right"><i class="fa fa-file f-left"></i><span>{{$cant_archivos}}</span></h2>
                        <p class="m-b-0 text-right"><a href="/archivos" class="text-white">Ver más</a></p>
                    </div>
                </div>
            </div>

            <!-- Carpetas -->
            <div class="col-md-4 col-xl-4">
                <div class="card bg-c-green order-card">
                    <div class="card-block">
                        <h5>Gestión de Carpetas</h5>
                        @php
                        use App\Models\Carpeta;
                        $cant_carpetas = Carpeta::count(); // Contar la cantidad de carpetas
                        @endphp
                        <h2 class="text-right"><i class="fa fa-folder f-left"></i><span>{{$cant_carpetas}}</span></h2>
                        <p class="m-b-0 text-right"><a href="/carpetas" class="text-white">Ver más</a></p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
