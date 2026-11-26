@extends('layouts.main')
@section('subtitulo','Inicio')
@section('contenido')

  <!-- HEADER -->
  <header class="bg-gray-200 rounded-2xl p-5 mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-base text-gray-500">De la Biblioteca</p>
    </div>
    <div class="flex items-center gap-3">
        <!-- Buscador funcional -->
        <form action="{{ route('libros.index') }}" method="GET" class="flex items-center bg-white border border-gray-300 rounded-xl px-3 py-2 w-72">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" name="buscar" placeholder="Buscar..." class="bg-transparent border-none outline-none ml-2 text-sm w-full">
        </form>

        <!-- Notificaciones -->
        <button class="relative bg-orange-400 border border-gray-300 rounded-xl w-10 h-10 flex items-center justify-center hover:bg-red-600">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/>
            </svg>
            <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
        </button>

        <!-- Perfil -->
        <button class="flex items-center gap-2 bg-white border border-gray-300 rounded-xl px-2 py-1.5 hover:bg-blue-100">
            <div class="w-8 h-8 rounded-full bg-blue-400 flex items-center justify-center text-white font-bold text-xs">
                GV
            </div>
            <svg class="w-3 h-3 text-gray-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <polyline points="6 9 12 15 18 9"/>
            </svg>
        </button>
    </div>
  </header>

  <!-- STATS CARDS (CONECTADAS A LA BD) -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">

    <!-- Total Libros -->
    <div class="bg-sky-300 rounded-2xl shadow-sm p-6">
      <div class="flex items-center gap-3 mb-3">
        <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center flex-shrink-0">
          <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" class="w-6 h-6"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
        </div>
        <div class="font-semibold text-[#1a1a2e]">Total Libros</div>
      </div>
      <div class="text-4xl font-bold text-[#1a1a2e] mb-1.5">{{ $totalLibros ?? 0 }}</div>
      <div class="text-sm text-green-700 flex items-center gap-1">
        Registrados en catálogo
      </div>
    </div>

    <!-- Usuarios Activos -->
    <div class="bg-purple-300 rounded-2xl shadow-sm p-6">
      <div class="flex items-center gap-3 mb-3">
        <div class="w-12 h-12 rounded-full bg-indigo-600 flex items-center justify-center flex-shrink-0">
          <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" class="w-6 h-6"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
        </div>
        <div class="font-semibold text-[#1a1a2e]">Usuarios Activos</div>
      </div>
      <div class="text-4xl font-bold text-[#1a1a2e] mb-1.5">{{ $totalUsuarios ?? 0 }}</div>
      <div class="text-sm text-green-700 flex items-center gap-1">
        Lectores registrados
      </div>
    </div>

    <!-- Préstamos Hoy -->
    <div class="bg-orange-300 rounded-2xl shadow-sm p-6">
      <div class="flex items-center gap-3 mb-3">
        <div class="w-12 h-12 rounded-full bg-amber-500 flex items-center justify-center flex-shrink-0">
          <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" class="w-6 h-6"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
        </div>
        <div class="font-semibold text-[#1a1a2e]">Préstamos Hoy</div>
      </div>
      <div class="text-4xl font-bold text-[#1a1a2e] mb-1.5">{{ $prestamosHoy ?? 0 }}</div>
      <div class="text-sm text-blue-700 flex items-center gap-1">
        Realizados hoy
      </div>
    </div>

    <!-- Devoluciones Pendientes -->
    <div class="bg-red-300 rounded-2xl shadow-sm p-6">
      <div class="flex items-center gap-3 mb-3">
        <div class="w-12 h-12 rounded-full bg-red-500 flex items-center justify-center flex-shrink-0">
          <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" class="w-6 h-6"><polyline points="9 14 4 9 9 4"/><path d="M20 20v-7a4 4 0 00-4-4H4"/></svg>
        </div>
        <div class="font-semibold text-[#1a1a2e]">Devoluciones Pendientes</div>
      </div>
      <div class="text-4xl font-bold text-[#1a1a2e] mb-1.5">{{ $pendientes ?? 0 }}</div>
      <div class="text-sm text-red-700 flex items-center gap-1">
        Por devolver
      </div>
    </div>

  </div>

  <!-- MIDDLE ROW: CHART + TABLE -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">

    <!-- CHART (Mantiene el diseño visual de barras) -->
    <div class="bg-white rounded-2xl shadow-sm p-6">
      <div class="flex items-start justify-between mb-5">
        <div>
          <h2 class="text-lg font-bold text-[#1a1a2e]">Préstamos semanales</h2>
          <p class="text-sm text-[#8a8fa3] mt-0.5">Últimos 7 días</p>
        </div>
      </div>
      <div class="relative h-60 mt-3">
        <div class="absolute left-0 top-0 bottom-8 flex flex-col justify-between text-xs text-[#8a8fa3]">
          <span>40</span><span>30</span><span>20</span><span>10</span><span>0</span>
        </div>
        <div class="absolute left-8 right-0 top-0 bottom-8 flex flex-col justify-between pointer-events-none">
          <div class="border-b border-gray-100 h-0"></div>
          <div class="border-b border-gray-100 h-0"></div>
          <div class="border-b border-gray-100 h-0"></div>
          <div class="border-b border-gray-100 h-0"></div>
          <div class="border-b border-gray-100 h-0"></div>
        </div>
        <div class="absolute left-8 right-0 bottom-0 h-[calc(100%-2rem)] flex items-end justify-around px-2">
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-10 bg-blue-600 rounded-t" style="height:40px"></div>
            <span class="text-sm text-gray-600 font-medium">Lun</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-10 bg-blue-600 rounded-t" style="height:65px"></div>
            <span class="text-sm text-gray-600 font-medium">Mar</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-10 bg-blue-600 rounded-t" style="height:85px"></div>
            <span class="text-sm text-gray-600 font-medium">Mié</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-10 bg-blue-600 rounded-t" style="height:110px"></div>
            <span class="text-sm text-gray-600 font-medium">Jue</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-10 bg-blue-600 rounded-t" style="height:90px"></div>
            <span class="text-sm text-gray-600 font-medium">Vie</span>
          </div>
        </div>
      </div>
    </div>

    <!-- TABLE (PRÉSTAMOS RECIENTES DINÁMICOS) -->
    <div class="bg-white rounded-2xl shadow-sm p-6">
      <div class="flex items-start justify-between mb-5">
        <div>
          <h2 class="text-lg font-bold text-[#1a1a2e]">Préstamos recientes</h2>
          <p class="text-sm text-[#8a8fa3] mt-0.5">Actividad reciente</p>
        </div>
        <a href="{{ route('prestamos.index') }}" class="text-blue-600 text-sm font-semibold hover:underline">Ver todo</a>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr>
              <th class="text-left text-xs font-bold text-gray-500 uppercase pb-3 border-b border-gray-100">#</th>
              <th class="text-left text-xs font-bold text-gray-500 uppercase pb-3 border-b border-gray-100">Usuario</th>
              <th class="text-left text-xs font-bold text-gray-500 uppercase pb-3 border-b border-gray-100">Libro</th>
              <th class="text-left text-xs font-bold text-gray-500 uppercase pb-3 border-b border-gray-100">Fecha</th>
              <th class="text-left text-xs font-bold text-gray-500 uppercase pb-3 border-b border-gray-100">Estado</th>
            </tr>
          </thead>
          <tbody>
            @forelse($ultimosPrestamos ?? [] as $index => $prestamo)
            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
              <td class="py-3.5 text-gray-400 text-sm">{{ $index + 1 }}</td>
              <td class="py-3.5 text-gray-700 font-medium">{{ $prestamo->usuario?->nombre_completo ?? 'Usuario' }}</td>
              <td class="py-3.5 text-gray-700">{{ $prestamo->detalles->first()?->libro?->titulo ?? 'Libro' }}</td>
              <td class="py-3.5 text-gray-700">{{ $prestamo->created_at->format('d M Y') }}</td>
              <td class="py-3.5">
                <span class="inline-block px-3 py-1 rounded-md text-xs font-semibold text-white bg-green-500">
                  {{ ucfirst($prestamo->estado) }}
                </span>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="py-6 text-center text-sm text-gray-400">Aún no hay préstamos registrados.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- POPULAR BOOKS (ÚLTIMOS 4 LIBROS REGISTRADOS EN TU BD) -->
  <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
    <div class="flex items-start justify-between mb-5">
      <div>
        <h2 class="text-lg font-bold text-[#1a1a2e]">Libros recientes</h2>
        <p class="text-sm text-[#8a8fa3] mt-0.5">Últimos libros agregados al catálogo</p>
      </div>
      <a href="{{ route('libros.index') }}" class="text-blue-600 text-sm font-semibold hover:underline">Ver todos</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      @forelse($ultimosLibros ?? [] as $index => $libro)
      <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100">
        <div class="flex gap-3.5 items-start mb-4">
          <div class="w-[72px] h-[105px] rounded-lg bg-gradient-to-br from-blue-900 via-blue-700 to-blue-900 flex-shrink-0 flex items-center justify-center text-white text-[11px] font-semibold text-center px-1.5 leading-tight shadow-md">
            {{ Str::limit($libro->titulo, 25) }}
          </div>
          <div>
            <div class="text-sm text-[#8a8fa3] mb-1">Libro #{{ $index + 1 }}</div>
            <div class="font-bold text-[#1a1a2e] text-[15px] mb-0.5">{{ $libro->titulo }}</div>
            <div class="text-sm text-[#8a8fa3]">{{ $libro->autores->first()?->nombre_completo ?? 'Autor registrado' }}</div>
          </div>
        </div>
        <div class="flex items-center justify-between pt-3 border-t border-gray-100 text-sm text-gray-600">
          <span>Stock: {{ $libro->cantidad_disponible }}</span>
          <span class="text-green-600 font-semibold">Disponible</span>
        </div>
      </div>
      @empty
      <p class="text-sm text-gray-400 col-span-4 text-center py-4">No hay libros registrados aún.</p>
      @endforelse
    </div>
  </div>

  <!-- FOOTER STATS -->
  <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl p-6 text-white">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
      <div class="text-center">
        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-2">
          <i class="fa-solid fa-book"></i>
        </div>
        <p class="text-2xl font-bold">{{ $totalLibros ?? 0 }}</p>
        <p class="text-sm text-indigo-200">Disponibles</p>
      </div>
      <div class="text-center">
        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-2">
          <i class="fa-solid fa-left-right"></i>
        </div>
        <p class="text-2xl font-bold">92%</p>
        <p class="text-sm text-indigo-200">Tasa de retorno</p>
      </div>
      <div class="text-center">
        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-2">
         <i class="fa-solid fa-users"></i>
        </div>
        <p class="text-2xl font-bold">{{ $totalUsuarios ?? 0 }}</p>
        <p class="text-sm text-indigo-200">Usuarios registrados</p>
      </div>
      <div class="text-center">
        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-2">
         <i class="fa-solid fa-book-open"></i>
        </div>
        <p class="text-2xl font-bold">{{ $pendientes ?? 0 }}</p>
        <p class="text-sm text-indigo-200">Reservas pendientes</p>
      </div>
    </div>
  </div> 
  

@endsection