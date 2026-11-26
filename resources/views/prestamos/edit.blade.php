@extends('layouts.main')

@section('subtitulo', 'Editar préstamo')

@section('boton-crear')
    <a href="{{ route('prestamos.index') }}" class="rounded bg-red-700 px-4 py-2 text-white hover:bg-red-500">Regresar</a>
@endsection

@section('contenido')
    <form action="{{ route('prestamos.update', $prestamo->id) }}" method="POST" class="grid grid-cols-2 gap-4">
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
            <select name="libro_id" id="libro_id" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                @foreach($libros as $libro)
                    <option value="{{ $libro->id }}" {{ old('libro_id', $prestamo->detalles->first()->libro_id ?? '') == $libro->id ? 'selected' : '' }}>
                        {{ $libro->titulo }} (disponibles: {{ $libro->cantidad_disponible }})
                    </option>
                @endforeach
            </select>
            @error('libro_id')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="fecha_prestamo">Fecha del préstamo</label>
            <input type="date" name="fecha_prestamo" id="fecha_prestamo" value="{{ old('fecha_prestamo', $prestamo->fecha_prestamo->format('Y-m-d')) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('fecha_prestamo')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="fecha_vencimiento">Fecha de vencimiento</label>
            <input type="date" name="fecha_vencimiento" id="fecha_vencimiento" value="{{ old('fecha_vencimiento', $prestamo->fecha_vencimiento->format('Y-m-d')) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('fecha_vencimiento')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="estado">Estado</label>
            <select name="estado" id="estado" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                <option value="activo" {{ old('estado', $prestamo->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
                <option value="devuelto" {{ old('estado', $prestamo->estado) == 'devuelto' ? 'selected' : '' }}>Devuelto</option>
                <option value="retrasado" {{ old('estado', $prestamo->estado) == 'retrasado' ? 'selected' : '' }}>Retrasado</option>
            </select>
            @error('estado')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2 flex flex-col">
            <label for="observaciones">Observaciones</label>
            <textarea name="observaciones" id="observaciones" class="rounded border border-gray-300 px-2 py-1">{{ old('observaciones', $prestamo->observaciones) }}</textarea>
            @error('observaciones')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2">
            <button type="submit" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-500">Guardar cambios</button>
        </div>
    </form>
@endsection
