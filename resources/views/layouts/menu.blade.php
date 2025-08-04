<li class="side-menus {{ Request::is('*') ? 'active' : '' }}">
    <a class="nav-link" href="/home">
        <i class=" fas fa-building"></i><span>Dashboard</span>
    </a>
    <a class="nav-link" href="/usuarios">
        <i class=" fas fa-users"></i><span>Usuarios</span>
    </a>
    <a class="nav-link" href="/roles">
        <i class=" fas fa-user-lock"></i><span>Roles</span>
    </a>
    <a class="nav-link" href="/blogs">
        <i class=" fas fa-blog"></i><span>Blogs</span>
    </a>
    <a class="nav-link" href="/productos">
        <i class=" fas fa-producto"></i><span>Documentos</span>
    </a>
    <!-- Archivos -->
    <a class="nav-link {{ Request::is('archivos*') ? 'active' : '' }}" href="/archivos">
        <i class="fas fa-file"></i><span>Archivos</span>
    </a>

    <!-- Carpetas -->
    <a class="nav-link {{ Request::is('carpetas*') ? 'active' : '' }}" href="/carpetas">
        <i class="fas fa-folder"></i><span>Carpetas</span>
    </a>
    
</li>