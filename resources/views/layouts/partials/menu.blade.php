<nav class="flex flex-col gap-5">
    <a href="{{ route('inicio') }}" class="flex items-center gap-3"><i class="fas fa-home"></i> Inicio</a>
    <a href="{{ route('usuarios.index') }}" class="flex items-center gap-3"><i class="fa-solid fa-building-columns"></i> usuarios</a>
    <a href="{{ route('libros.index') }}" class="flex items-center gap-3"><i class="fa-solid fa-book"></i> Libros</a>
    <a href="{{ route('categorias.index') }}" class="flex items-center gap-3"><i class="fa-solid fa-tags"></i> Categorias</a>
    <a href="{{ route('prestamos.index') }}" class="flex items-center gap-3"><i class="fa-solid fa-book-open-reader"></i> prestamos</a>
    <a href="{{ route('autores.index') }}" class="flex items-center gap-3"><i class="fa-solid fa-users"></i> Autores</a>
    <a href="{{ route('devoluciones.index') }}" class="flex items-center gap-3"><i class="fa-solid fa-users"></i> Devoluciones</a>
    <a href="{{ route('sanciones.index') }}" class="flex items-center gap-3"><i class="fa-solid fa-users"></i> Sanciones</a>
</nav>