@extends('layouts.main')

@section('subtitulo', 'Nuevo autor')

@section('boton-crear')
    <a href="{{ route('autores.index') }}" class="rounded bg-red-700 px-4 py-2 text-white hover:bg-red-500">
        Regresar
    </a>
@endsection

@section('contenido')
    <form action="{{ route('autores.store') }}" method="POST" class="grid grid-cols-2 gap-4">
        @csrf

        <div class="flex flex-col">
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('nombre')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="apellido">Apellido</label>
            <input type="text" name="apellido" id="apellido" value="{{ old('apellido') }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('apellido')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="nacionalidad">Nacionalidad</label>
            <input type="text" name="nacionalidad" id="nacionalidad" value="{{ old('nacionalidad') }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('nacionalidad')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="biografia">Biografía</label>
            <textarea name="biografia" id="biografia" class="rounded border border-gray-300 px-2 py-1">{{ old('biografia') }}</textarea>
            @error('biografia')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2">
            <button type="submit" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-500">Guardar</button>
        </div>
    </form>
@endsection
