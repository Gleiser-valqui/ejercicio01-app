@extends('layouts.main')

@section('subtitulo', 'Nueva devolución')

@section('boton-crear')
    <a href="{{ route('devoluciones.index') }}" class="rounded bg-red-700 px-4 py-2 text-white hover:bg-red-500">Regresar</a>
@endsection

@section('contenido')
    <form action="{{ route('devoluciones.store') }}" method="POST" class="grid grid-cols-2 gap-4">
        @csrf

        <div class="flex flex-col">
            <label for="prestamo_id">Préstamo</label>
            <select name="prestamo_id" id="prestamo_id" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                <option value="">Seleccione un préstamo</option>
                @foreach($prestamos as $prestamo)
                    <option value="{{ $prestamo->id }}" {{ old('prestamo_id') == $prestamo->id ? 'selected' : '' }}>
                        Préstamo #{{ $prestamo->id }} - {{ $prestamo->usuario->nombres ?? 'Sin usuario' }}
                    </option>
                @endforeach
            </select>
            @error('prestamo_id')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="fecha_devolucion">Fecha de devolución</label>
            <input type="date" name="fecha_devolucion" id="fecha_devolucion" value="{{ old('fecha_devolucion', date('Y-m-d')) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('fecha_devolucion')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="estado_libro">Estado del libro</label>
            <select name="estado_libro" id="estado_libro" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                <option value="Bueno" {{ old('estado_libro', 'Bueno') == 'Bueno' ? 'selected' : '' }}>Bueno</option>
                <option value="Dañado" {{ old('estado_libro') == 'Dañado' ? 'selected' : '' }}>Dañado</option>
            </select>
            @error('estado_libro')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2 flex flex-col">
            <label for="observaciones">Observaciones</label>
            <textarea name="observaciones" id="observaciones" class="rounded border border-gray-300 px-2 py-1">{{ old('observaciones') }}</textarea>
            @error('observaciones')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2">
            <button type="submit" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-500">Guardar</button>
        </div>
    </form>
@endsection
