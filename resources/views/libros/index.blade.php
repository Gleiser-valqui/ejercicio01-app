@extends('layouts.main')

@section('subtitulo', 'Libros')

@section('boton-crear')
    <a href="{{ route('libros.create') }}" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-500">Crear libro</a>
@endsection

@section('contenido')
    @if(session('correcto'))
        <p class="mb-4 rounded bg-green-500 px-4 py-2 text-white">{{ session('correcto') }}</p>
    @endif

    <div class="flex w-full overflow-auto">
        <table class="w-full border-collapse border border-gray-300 bg-white shadow-2xs">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border border-gray-300 px-3 py-2 text-left">Título</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Código</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Autor</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Categoría</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Disponible</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Estado</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($libros as $libro)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 px-3 py-2">{{ $libro->titulo }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $libro->cod_sbn }}</td>
                        <td class="border border-gray-300 px-3 py-2">
                            @forelse($libro->autores as $autor)
                                {{ $autor->nombre }} {{ $autor->apellido }}@if(!$loop->last), @endif
                            @empty
                                Sin autor
                            @endforelse
                        </td>
                        <td class="border border-gray-300 px-3 py-2">{{ $libro->categoria->nombre ?? 'Sin categoría' }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $libro->cantidad_disponible }} / {{ $libro->cantidad_total }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $libro->estado }}</td>
                        <td class="border border-gray-300 px-3 py-2">
                            <div class="flex gap-2">
                                <a href="{{ route('libros.edit', $libro->id) }}" class="rounded bg-green-600 px-3 py-1 text-white hover:bg-green-500">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="rounded bg-red-600 px-3 py-1 text-white"
                                    onclick="document.getElementById('modal-delete-{{ $libro->id }}').classList.remove('hidden')">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 hidden" id="modal-delete-{{ $libro->id }}">
                                    <div class="rounded bg-white p-5 shadow-lg">
                                        <h1 class="rounded bg-red-400 p-2">Confirmar eliminación</h1>
                                        <p class="mb-4 mt-4 px-2">¿Estás seguro de que deseas eliminar el libro {{ $libro->titulo }}?</p>
                                        <div class="flex justify-end space-x-2 rounded bg-gray-200 p-2">
                                            <button type="button" class="rounded bg-gray-400 px-4 py-1 text-white"
                                                onclick="document.getElementById('modal-delete-{{ $libro->id }}').classList.add('hidden')">
                                                Cancelar
                                            </button>
                                            <form action="{{ route('libros.destroy', $libro->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded bg-red-600 px-4 py-1 text-white">Eliminar</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="border border-gray-300 py-4 text-center">No hay libros registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
