@extends('layouts.main')

@section('subtitulo', 'Nuevo usuario')

@section('boton-crear')
    <a href="{{ route('usuarios.index') }}" class="rounded bg-red-700 px-4 py-2 text-white hover:bg-red-500">Regresar</a>
@endsection

@section('contenido')
    <form action="{{ route('usuarios.store') }}" method="POST" class="grid grid-cols-2 gap-4">
        @csrf

        <div class="flex flex-col">
            <label for="dni">DNI</label>
            <input type="text" name="dni" id="dni" value="{{ old('dni') }}" maxlength="8" class="rounded border border-gray-300 px-2 py-1" required>
            @error('dni')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="nombres">Nombres</label>
            <input type="text" name="nombres" id="nombres" value="{{ old('nombres') }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('nombres')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="apellidos">Apellidos</label>
            <input type="text" name="apellidos" id="apellidos" value="{{ old('apellidos') }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('apellidos')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="tipo">Tipo</label>
            <select name="tipo" id="tipo" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                <option value="Estudiante" {{ old('tipo', 'Estudiante') == 'Estudiante' ? 'selected' : '' }}>Estudiante</option>
                <option value="Docente" {{ old('tipo') == 'Docente' ? 'selected' : '' }}>Docente</option>
            </select>
            @error('tipo')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('email')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="telefono">Teléfono</label>
            <input type="text" name="telefono" id="telefono" value="{{ old('telefono') }}" class="rounded border border-gray-300 px-2 py-1">
            @error('telefono')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="grado_seccion">Grado y sección</label>
            <input type="text" name="grado_seccion" id="grado_seccion" value="{{ old('grado_seccion') }}" class="rounded border border-gray-300 px-2 py-1">
            @error('grado_seccion')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="foto_url">Foto (URL)</label>
            <input type="url" name="foto_url" id="foto_url" value="{{ old('foto_url') }}" class="rounded border border-gray-300 px-2 py-1">
            @error('foto_url')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="estado">Estado</label>
            <select name="estado" id="estado" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                <option value="Activo" {{ old('estado', 'Activo') == 'Activo' ? 'selected' : '' }}>Activo</option>
                <option value="Sancionado" {{ old('estado') == 'Sancionado' ? 'selected' : '' }}>Sancionado</option>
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
