<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inicio</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
    <div class="flex min-h-screen"><!-- div contenedor -->
        <!-- menu lateral -->
         <div class="w-75 bg-gray-800 flex flex-col justify-between">
            <div>
                <div class="text-white flex p-4 items-center gap-3">
                    <div class="bg-blue-700 p-3 rounded-lg"><!-- logo -->
                        <i class="fa-solid fa-users-gear text-2xl"></i>
                    </div>Panel de Administrador
                </div>
                <div class="text-white py-4 px-3">
                    <!-- menu lateral -->
                    @include('layouts.partials.menu')
                </div><!-- fin del menú del sidebar -->
            </div>
              <div class="flex justify-center items-center p-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 hover:bg-red-600 rounded">
                        Cerrar Sesión
                    </button>
                </form>
            </div>
         </div>
         <!-- contenido principal -->
          <div class="flex-1">
            <!-- encabezado del contenido principla -->
            <div class="bg-slate-200 p-4">
                <div class="bg-slate-200 p-4 flex justify-between items-center px-4">
                    <div>Sistema de gestion de biblioteca | <span class="font-bold text-lg">@yield('subtitulo')</span>
                    </div>
                    <div>
                        @yield('boton-crear')
                    </div>
                </div>
                <!-- fin del encabezado -->
            </div>
            
            <!-- contenido del contenidom principal -->
            <div class="p-5">
                @yield('contenido')
            </div>
        </div>
          
    </div>
</body>
</html>