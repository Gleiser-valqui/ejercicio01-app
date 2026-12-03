@extends('layouts.main')

@section('subtitulo', 'Editar libro')

@section('boton-crear')
    <a href="{{ route('libros.index') }}" class="rounded bg-red-700 px-4 py-2 text-white hover:bg-red-500">Regresar</a>
@endsection

@section('contenido')
    @if(session('error'))
        <p class="mb-4 rounded bg-red-500 px-4 py-2 text-white">{{ session('error') }}</p>
    @endif

    <form action="{{ route('libros.update', $libro->id) }}" method="POST" class="grid grid-cols-2 gap-4">
        @csrf
        @method('PUT')

        <div class="flex flex-col">
            <label for="titulo">Título</label>
            <input type="text" name="titulo" id="titulo" value="{{ old('titulo', $libro->titulo) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('titulo')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="cod_sbn">Código</label>
            <input type="text" name="cod_sbn" id="cod_sbn" value="{{ old('cod_sbn', $libro->cod_sbn) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('cod_sbn')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="editorial">Editorial</label>
            <input type="text" name="editorial" id="editorial" value="{{ old('editorial', $libro->editorial) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('editorial')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="anio_publicacion">Año de publicación</label>
            <input type="date" name="anio_publicacion" id="anio_publicacion" value="{{ old('anio_publicacion', $libro->anio_publicacion) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('anio_publicacion')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="autor_id">Autor</label>
            <select name="autor_id" id="autor_id" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                @foreach($autores as $autor)
                    <option value="{{ $autor->id }}" {{ old('autor_id', $libro->autores->first()?->id) == $autor->id ? 'selected' : '' }}>
                        {{ $autor->nombre }} {{ $autor->apellido }}
                    </option>
                @endforeach
            </select>
            @error('autor_id')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="categoria_id">Categoría</label>
            <select name="categoria_id" id="categoria_id" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}" {{ old('categoria_id', $libro->categoria_id) == $categoria->id ? 'selected' : '' }}>{{ $categoria->nombre }}</option>
                @endforeach
            </select>
            @error('categoria_id')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="cantidad_total">Cantidad total</label>
            <input type="number" name="cantidad_total" id="cantidad_total" value="{{ old('cantidad_total', $libro->cantidad_total) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('cantidad_total')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="cantidad_disponible">Cantidad disponible</label>
            <input type="number" name="cantidad_disponible" id="cantidad_disponible" value="{{ old('cantidad_disponible', $libro->cantidad_disponible) }}" class="rounded border border-gray-300 px-2 py-1" required>
            @error('cantidad_disponible')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="rounded border border-gray-300 px-2 py-1">{{ old('descripcion', $libro->descripcion) }}</textarea>
            @error('descripcion')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col">
            <label for="estado">Estado</label>
            <select name="estado" id="estado" class="rounded border border-gray-300 bg-white px-2 py-1" required>
                <option value="Disponible" {{ old('estado', $libro->estado) == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                <option value="Agotado" {{ old('estado', $libro->estado) == 'Agotado' ? 'selected' : '' }}>Agotado</option>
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
