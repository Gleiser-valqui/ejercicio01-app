<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Biblioteca</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
    <div class="flex min-h-screen"><!-- div contenedor -->
        <!-- menu lateral -->
         <div class="w-75 bg-gray-800 flex flex-col justify-between">
            <div class="flex flex-col">
                <div class="text-white flex p-4 items-center gap-5">
                    <div class="bg-blue-700 p-3 rounded-lg"><!-- logo -->
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <span class="font-bold text-lg">Sistema de Biblioteca</span>
                </div><!-- fin del logo -->
                <div class="text-white  py-4 px-5">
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
         </div><!-- fin del menu lateral -->
         <!-- contenido principal -->
         <div class="flex-1 bg-slate-100 flex flex-col">
            <!-- encabezado del contenido principal -->
            <div class="bg-slate-200 px-5 py-3 flex justify-between items-center w-full shrink-0">
                <!-- titulo del encabezado -->
                <div>
                    Sistema de gestion de biblioteca | <span class="font-bold text-lg">@yield('subtitulo')</span>
                </div>
                <!-- boton crear a la derecha -->
                <div class="flex items-center shrink-0">
                    @yield('boton-crear')
                </div>
            </div>
            <!-- fin del encabezado -->

            <!-- contenido del contenido principal -->
            <div class="p-3 flex-1 min-h-0 overflow-hidden">
                @yield('contenido')
            </div>
        </div>
        </div>
    </div>
</body>
</html>
