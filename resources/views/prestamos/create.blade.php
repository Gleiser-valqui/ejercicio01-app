@extends('layouts.main')

@section('subtitulo', 'Nuevo préstamo')

@section('boton-crear')
    <a href="{{ route('prestamos.index') }}" class="rounded bg-red-700 px-4 py-2 text-white hover:bg-red-500">Regresar</a>
@endsection

@section('contenido')
    <form action="{{ route('prestamos.store') }}" method="POST" class="grid grid-cols-2 gap-4" x-data="{ libroSeleccionado: @js(old('libros.0', '')) }">
        @csrf

        <div class="flex flex-col">
            <label for="usuario_id">Usuario</label>
            <select name="usuario_id" id="usuario_id" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                <option value="">Seleccione un usuario</option>
                @foreach($usuarios as $usuario)
                    <option value="{{ $usuario->id }}" {{ old('usuario_id') == $usuario->id ? 'selected' : '' }}>
                        {{ $usuario->nombres }} {{ $usuario->apellidos }} ({{ $usuario->dni }})
                    </option>
                @endforeach
            </select>
            @error('usuario_id')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="libro_id">Libro</label>
            <select id="libro_id" x-model="libroSeleccionado" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                <option value="">Seleccione un libro</option>
                @foreach($libros as $libro)
                    <option value="{{ $libro->id }}" {{ old('libros.0') == $libro->id ? 'selected' : '' }}>
                        {{ $libro->titulo }} (disponibles: {{ $libro->cantidad_disponible }})
                    </option>
                @endforeach
            </select>
            <input type="hidden" name="libros[]" :value="libroSeleccionado">
            @error('libros')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
            @error('libros.0')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="fecha_prestamo">Fecha del préstamo</label>
            <input type="date" name="fecha_prestamo" id="fecha_prestamo" value="{{ old('fecha_prestamo', date('Y-m-d')) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('fecha_prestamo')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="fecha_vencimiento">Fecha de vencimiento</label>
            <input type="date" name="fecha_vencimiento" id="fecha_vencimiento" value="{{ old('fecha_vencimiento') }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('fecha_vencimiento')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="estado">Estado</label>
            <select name="estado" id="estado" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                <option value="pendiente" {{ old('estado', 'pendiente') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="devuelto" {{ old('estado') == 'devuelto' ? 'selected' : '' }}>Devuelto</option>
            </select>
            @error('estado')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2">
            <button type="submit" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-500">Guardar</button>
        </div>
    </form>
@endsection
