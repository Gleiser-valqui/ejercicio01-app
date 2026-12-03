@extends('layouts.main')

@section('subtitulo', 'Editar préstamo')

@section('boton-crear')
    <a href="{{ route('prestamos.index') }}" class="rounded bg-red-700 px-4 py-2 text-white hover:bg-red-500">Regresar</a>
@endsection

@section('contenido')
    <form action="{{ route('prestamos.update', $prestamo->id) }}" method="POST" class="grid grid-cols-2 gap-4" x-data="{ libroSeleccionado: @js(old('libros.0', $prestamo->detalles->first()->id_libro ?? '')) }">
        @csrf
        @method('PUT')

        <div class="flex flex-col">
            <label for="usuario_id">Usuario</label>
            <select name="usuario_id" id="usuario_id" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                @foreach($usuarios as $usuario)
                    <option value="{{ $usuario->id }}" {{ old('usuario_id', $prestamo->usuario_id) == $usuario->id ? 'selected' : '' }}>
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
                @foreach($libros as $libro)
                    <option value="{{ $libro->id }}" {{ old('libros.0', $prestamo->detalles->first()->id_libro ?? '') == $libro->id ? 'selected' : '' }}>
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
            <input type="date" name="fecha_prestamo" id="fecha_prestamo" value="{{ old('fecha_prestamo', $prestamo->fecha_prestamo) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('fecha_prestamo')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="fecha_vencimiento">Fecha de vencimiento</label>
            <input type="date" name="fecha_vencimiento" id="fecha_vencimiento" value="{{ old('fecha_vencimiento', $prestamo->fecha_vencimiento) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('fecha_vencimiento')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="estado">Estado</label>
            <select name="estado" id="estado" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                <option value="pendiente" {{ old('estado', $prestamo->estado) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="devuelto" {{ old('estado', $prestamo->estado) == 'devuelto' ? 'selected' : '' }}>Devuelto</option>
            </select>
            @error('estado')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2">
            <button type="submit" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-500">Guardar cambios</button>
        </div>
    </form>
@endsection
