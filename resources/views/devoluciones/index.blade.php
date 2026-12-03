@extends('layouts.main')

@section('subtitulo', 'Devoluciones')

@section('boton-crear')
    <a href="{{ route('devoluciones.create') }}" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-500">Nueva devolución</a>
@endsection

@section('contenido')
<div class="flex items-center justify-between mt-4 mb-4">
    <h1>Bienvenido a la lista de devoluciones</h1>
</div>
    @if(session('correcto'))
        <p class="mb-4 rounded bg-green-500 px-4 py-2 text-white">{{ session('correcto') }}</p>
    @endif
    @if(session('error'))
        <p class="mb-4 rounded bg-red-500 px-4 py-2 text-white">{{ session('error') }}</p>
    @endif

    <div class="flex w-full overflow-auto">
        <table class="w-full border-collapse border border-gray-300 bg-white shadow-2xs">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border border-gray-300 px-3 py-2 text-left">Préstamo</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Fecha de devolución</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Estado del libro</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Observaciones</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($devoluciones as $devolucion)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 px-3 py-2">Préstamo #{{ $devolucion->prestamo_id }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $devolucion->fecha_devolucion }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $devolucion->estado_libro }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $devolucion->observaciones }}</td>
                        <td class="border border-gray-300 px-3 py-2">
                            <div class="flex gap-2" x-data="{ modalAbierto: false }">
                                <a href="{{ route('devoluciones.edit', $devolucion->id) }}" class="rounded bg-green-600 px-3 py-1 text-white hover:bg-green-500">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="rounded bg-red-600 px-3 py-1 text-white"
                                    @click="modalAbierto = true">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <div x-show="modalAbierto" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/30">
                                    <div class="rounded bg-white p-5 shadow-lg">
                                        <h1 class="rounded bg-red-400 p-2">Confirmar eliminación</h1>
                                        <p class="mb-4 mt-4 px-2">¿Estás seguro de que deseas eliminar la devolución #{{ $devolucion->id }}?</p>
                                        <div class="flex justify-end space-x-2 rounded bg-gray-200 p-2">
                                            <button type="button" class="rounded bg-gray-400 px-4 py-1 text-white"
                                                @click="modalAbierto = false">
                                                Cancelar
                                            </button>
                                            <form action="{{ route('devoluciones.destroy', $devolucion->id) }}" method="POST">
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
                        <td colspan="5" class="border border-gray-300 py-4 text-center">No hay devoluciones registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
