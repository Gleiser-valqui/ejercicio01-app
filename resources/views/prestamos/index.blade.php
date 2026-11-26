@extends('layouts.main')

@section('subtitulo', 'Préstamos')

@section('boton-crear')
    <a href="{{ route('prestamos.create') }}" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-500">Nuevo préstamo</a>
@endsection

@section('contenido')
    @if(session('correcto'))
        <p class="mb-4 rounded bg-green-500 px-4 py-2 text-white">{{ session('correcto') }}</p>
    @endif

    <div class="flex w-full overflow-auto">
        <table class="w-full border-collapse border border-gray-300 bg-white shadow-2xs">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border border-gray-300 px-3 py-2 text-left">Usuario</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Libro</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Fecha del préstamo</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Fecha de vencimiento</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Estado</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prestamos as $prestamo)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 px-3 py-2">{{ $prestamo->usuario->nombres ?? 'Sin usuario' }} {{ $prestamo->usuario->apellidos ?? '' }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $prestamo->detalles->first()->libro->titulo ?? 'Sin libro' }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $prestamo->fecha_prestamo->format('Y-m-d') }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $prestamo->fecha_vencimiento->format('Y-m-d') }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $prestamo->estado }}</td>
                        <td class="border border-gray-300 px-3 py-2">
                            <div class="flex gap-2">
                                <a href="{{ route('prestamos.edit', $prestamo->id) }}" class="rounded bg-green-600 px-3 py-1 text-white hover:bg-green-500">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="rounded bg-red-600 px-3 py-1 text-white"
                                    onclick="document.getElementById('modal-delete-{{ $prestamo->id }}').classList.remove('hidden')">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 hidden" id="modal-delete-{{ $prestamo->id }}">
                                    <div class="rounded bg-white p-5 shadow-lg">
                                        <h1 class="rounded bg-red-400 p-2">Confirmar eliminación</h1>
                                        <p class="mb-4 mt-4 px-2">¿Estás seguro de que deseas eliminar el préstamo #{{ $prestamo->id }}?</p>
                                        <div class="flex justify-end space-x-2 rounded bg-gray-200 p-2">
                                            <button type="button" class="rounded bg-gray-400 px-4 py-1 text-white"
                                                onclick="document.getElementById('modal-delete-{{ $prestamo->id }}').classList.add('hidden')">
                                                Cancelar
                                            </button>
                                            <form action="{{ route('prestamos.destroy', $prestamo->id) }}" method="POST">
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
                    <tr><td colspan="6" class="border border-gray-300 py-4 text-center">No hay préstamos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
