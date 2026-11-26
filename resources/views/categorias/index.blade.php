@extends('layouts.main')

@section('subtitulo', 'Categorías')

@section('boton-crear')
    <a href="{{ route('categorias.create') }}" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-500">Crear categoría</a>
@endsection

@section('contenido')
    @if(session('correcto'))
        <p class="mb-4 rounded bg-green-500 px-4 py-2 text-white">{{ session('correcto') }}</p>
    @endif

    <div class="flex w-full overflow-auto">
        <table class="w-full border-collapse border border-gray-300 bg-white shadow-2xs">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border border-gray-300 px-3 py-2 text-left">Nombre</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Descripción</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Estado</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categorias as $categoria)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 px-3 py-2">{{ $categoria->nombre }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $categoria->descripcion }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $categoria->estado }}</td>
                        <td class="border border-gray-300 px-3 py-2">
                            <div class="flex gap-2">
                                <a href="{{ route('categorias.edit', $categoria->id) }}" class="rounded bg-green-600 px-3 py-1 text-white hover:bg-green-500">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="rounded bg-red-600 px-3 py-1 text-white"
                                    onclick="document.getElementById('modal-delete-{{ $categoria->id }}').classList.remove('hidden')">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 hidden" id="modal-delete-{{ $categoria->id }}">
                                    <div class="rounded bg-white p-5 shadow-lg">
                                        <h1 class="rounded bg-red-400 p-2">Confirmar eliminación</h1>
                                        <p class="mb-4 mt-4 px-2">¿Estás seguro de que deseas eliminar la categoría {{ $categoria->nombre }}?</p>
                                        <div class="flex justify-end space-x-2 rounded bg-gray-200 p-2">
                                            <button type="button" class="rounded bg-gray-400 px-4 py-1 text-white"
                                                onclick="document.getElementById('modal-delete-{{ $categoria->id }}').classList.add('hidden')">
                                                Cancelar
                                            </button>
                                            <form action="{{ route('categorias.destroy', $categoria->id) }}" method="POST">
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
                    <tr>
                        <td colspan="4" class="border border-gray-300 py-4 text-center">No hay categorías registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
