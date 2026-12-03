@extends('layouts.main')

@section('subtitulo', 'Editar devolución')

@section('boton-crear')
    <a href="{{ route('devoluciones.index') }}" class="rounded bg-red-700 px-4 py-2 text-white hover:bg-red-500">Regresar</a>
@endsection

@section('contenido')
    <form action="{{ route('devoluciones.update', $devolucion->id) }}" method="POST" class="grid grid-cols-2 gap-4">
        @csrf
        @method('PUT')

        <div class="flex flex-col">
            <label for="prestamo_id">Préstamo asociado</label>
            <input type="hidden" name="prestamo_id" id="prestamo_id" value="{{ old('prestamo_id', $devolucion->prestamo_id) }}">
            <input type="text" value="Préstamo #{{ old('prestamo_id', $devolucion->prestamo_id) }}" class="rounded border border-gray-300 bg-gray-100 px-2 py-1" disabled>
        </div>

        <div class="flex flex-col">
            <label for="fecha_devolucion">Fecha de devolución</label>
            <input type="date" name="fecha_devolucion" id="fecha_devolucion" value="{{ old('fecha_devolucion', $devolucion->fecha_devolucion) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('fecha_devolucion')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="estado_libro">Estado del libro</label>
            <select name="estado_libro" id="estado_libro" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                <option value="Bueno" {{ old('estado_libro', $devolucion->estado_libro) == 'Bueno' ? 'selected' : '' }}>Bueno</option>
                <option value="Dañado" {{ old('estado_libro', $devolucion->estado_libro) == 'Dañado' ? 'selected' : '' }}>Dañado</option>
            </select>
            @error('estado_libro')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2 flex flex-col">
            <label for="observaciones">Observaciones</label>
            <textarea name="observaciones" id="observaciones" class="rounded border border-gray-300 px-2 py-1">{{ old('observaciones', $devolucion->observaciones) }}</textarea>
            @error('observaciones')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2">
            <button type="submit" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-500">Guardar cambios</button>
        </div>
    </form>
@endsection
