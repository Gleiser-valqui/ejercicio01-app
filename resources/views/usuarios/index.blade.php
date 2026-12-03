@extends('layouts.main')

@section('subtitulo', 'Usuarios')

@section('boton-crear')
    <a href="{{ route('usuarios.create') }}" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-500">Crear usuario</a>
@endsection

@section('contenido')
<div class="flex items-center justify-between mt-4 mb-4">
    <h1>Bienvenido a la lista de usuarios</h1>
</div>
    @if(session('correcto'))
        <p class="mb-4 rounded bg-green-500 px-4 py-2 text-white">{{ session('correcto') }}</p>
    @endif

    <div class="flex w-full overflow-auto">
        <table class="w-full border-collapse border border-gray-300 bg-white shadow-2xs">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border border-gray-300 px-3 py-2 text-left">DNI</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Nombres</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Apellidos</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Tipo</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Email</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Teléfono</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Estado</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usuarios as $usuario)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 px-3 py-2">{{ $usuario->dni }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $usuario->nombres }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $usuario->apellidos }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $usuario->tipo }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $usuario->email }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $usuario->telefono }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $usuario->estado }}</td>
                        <td class="border border-gray-300 px-3 py-2">
                            <div class="flex gap-2" x-data="{ modalAbierto: false }">
                                <a href="{{ route('usuarios.edit', $usuario->id) }}" class="rounded bg-green-600 px-3 py-1 text-white hover:bg-green-500">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="rounded bg-red-600 px-3 py-1 text-white"
                                    @click="modalAbierto = true">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <div x-show="modalAbierto" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/30">
                                    <div class="rounded bg-white p-5 shadow-lg">
                                        <h1 class="rounded bg-red-400 p-2">Confirmar eliminación</h1>
                                        <p class="mb-4 mt-4 px-2">¿Estás seguro de que deseas eliminar al usuario {{ $usuario->nombres }} {{ $usuario->apellidos }}?</p>
                                        <div class="flex justify-end space-x-2 rounded bg-gray-200 p-2">
                                            <button type="button" class="rounded bg-gray-400 px-4 py-1 text-white"
                                                @click="modalAbierto = false">
                                                Cancelar
                                            </button>
                                            <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST">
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
                    <tr><td colspan="8" class="border border-gray-300 py-4 text-center">No hay usuarios registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
