@extends('layouts.main')

@section('subtitulo', 'Editar sanción')

@section('boton-crear')
    <a href="{{ route('sanciones.index') }}" class="rounded bg-red-700 px-4 py-2 text-white hover:bg-red-500">Regresar</a>
@endsection

@section('contenido')
    <form action="{{ route('sanciones.update', $sancion->id) }}" method="POST" class="grid grid-cols-2 gap-4">
        @csrf
        @method('PUT')

        <div class="flex flex-col">
            <label for="usuario_id">Usuario</label>
            <select name="usuario_id" id="usuario_id" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                @foreach($usuarios as $usuario)
                    <option value="{{ $usuario->id }}" {{ old('usuario_id', $sancion->usuario_id) == $usuario->id ? 'selected' : '' }}>
                        {{ $usuario->nombres }} {{ $usuario->apellidos }}
                    </option>
                @endforeach
            </select>
            @error('usuario_id')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="prestamo_id">Préstamo (opcional)</label>
            <select name="prestamo_id" id="prestamo_id" class="rounded border border-gray-300 bg-white px-2 py-1">
                <option value="">Sin préstamo asociado</option>
                @foreach($prestamos as $prestamo)
                    <option value="{{ $prestamo->id }}" {{ old('prestamo_id', $sancion->prestamo_id) == $prestamo->id ? 'selected' : '' }}>Préstamo #{{ $prestamo->id }}</option>
                @endforeach
            </select>
            @error('prestamo_id')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="tipo">Tipo</label>
            <select name="tipo" id="tipo" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                <option value="Multa" {{ old('tipo', $sancion->tipo) == 'Multa' ? 'selected' : '' }}>Multa</option>
                <option value="Suspensión" {{ old('tipo', $sancion->tipo) == 'Suspensión' ? 'selected' : '' }}>Suspensión</option>
                <option value="Amonestación" {{ old('tipo', $sancion->tipo) == 'Amonestación' ? 'selected' : '' }}>Amonestación</option>
            </select>
            @error('tipo')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="es_multa">¿Es multa?</label>
            <select name="es_multa" id="es_multa" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                <option value="0" {{ old('es_multa', $sancion->es_multa) == 0 ? 'selected' : '' }}>No</option>
                <option value="1" {{ old('es_multa', $sancion->es_multa) == 1 ? 'selected' : '' }}>Sí</option>
            </select>
            @error('es_multa')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="monto">Monto</label>
            <input type="number" step="0.01" name="monto" id="monto" value="{{ old('monto', $sancion->monto) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('monto')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="dias_suspension">Días de suspensión</label>
            <input type="number" name="dias_suspension" id="dias_suspension" value="{{ old('dias_suspension', $sancion->dias_suspension) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('dias_suspension')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="fecha_inicio">Fecha de inicio</label>
            <input type="date" name="fecha_inicio" id="fecha_inicio" value="{{ old('fecha_inicio', $sancion->fecha_inicio ? $sancion->fecha_inicio->format('Y-m-d') : '') }}" class="rounded border border-gray-300 px-2 py-1">
            @error('fecha_inicio')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="fecha_fin">Fecha de fin</label>
            <input type="date" name="fecha_fin" id="fecha_fin" value="{{ old('fecha_fin', $sancion->fecha_fin ? $sancion->fecha_fin->format('Y-m-d') : '') }}" class="rounded border border-gray-300 px-2 py-1">
            @error('fecha_fin')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="estado">Estado</label>
            <select name="estado" id="estado" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                <option value="Activa" {{ old('estado', $sancion->estado) == 'Activa' ? 'selected' : '' }}>Activa</option>
                <option value="Pagada" {{ old('estado', $sancion->estado) == 'Pagada' ? 'selected' : '' }}>Pagada</option>
                <option value="Cumplida" {{ old('estado', $sancion->estado) == 'Cumplida' ? 'selected' : '' }}>Cumplida</option>
            </select>
            @error('estado')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2 flex flex-col">
            <label for="motivo">Motivo</label>
            <textarea name="motivo" id="motivo" class="rounded border border-gray-300 px-2 py-1" required>{{ old('motivo', $sancion->motivo) }}</textarea>
            @error('motivo')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2">
            <button type="submit" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-500">Guardar cambios</button>
        </div>
    </form>
@endsection
