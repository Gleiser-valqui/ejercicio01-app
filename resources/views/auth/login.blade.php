<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Iniciar Sesión - Biblioteca Escolar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-xl overflow-hidden grid grid-cols-1 md:grid-cols-2 border border-slate-200">
        <div class="bg-blue-800 text-white p-8 flex flex-col justify-center gap-4">
            <div class="flex flex-col items-center gap-5">
                <span class="text-sm text-blue-300 font-bold ">
                    SISTEMA DE GESTIÓN DE BIBLIOTECA ESCOLAR
                </span>
                 <div class="bg-white p-4 rounded-full shadow-lg">
                    <i class="fas fa-book-open text-blue-500 text-3xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-white">
                    Biblioteca Escolar
                </h1>
                <span class="text-sm text-blue-200 text-center">
                    Bienvenido al sistema de gestión de biblioteca escolar. Por favor, ingresa tus credenciales para acceder a tu cuenta.   
                </span>
            </div>
        </div>
        <!-- PARTE 2: Formulario para loguearse -->
        <div class="flex items-center justify-center p-8">
            <form method="POST" action="{{ route('login') }}" class="w-full shadow rounded-lg bg-white p-5 flex gap-5 flex-col">
                @csrf
                <div><!-- header -->
                    <h1 class="text-2xl font-bold">Bienvenido De Nuevo</h1>
                    <span class="text-sm text-gray-600 gap-4">Por favor, ingresa tus credenciales para iniciar sesión.</span>
                </div>
                <div class="text-base"><!-- body -->
                    <div class="flex flex-col gap-2">
                        <label for="email" class="text-sm font-medium">Ingrese su email</label>
                        <div class="relative flex items-center">
                            <i class="fa-solid fa-envelope absolute left-3 text-gray-400"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="w-full border border-gray-300 pl-10 pr-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        @error('email')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-2 mt-4">
                        <label for="password" class="text-sm font-medium">Ingrese su contraseña</label>
                        <div class="relative flex items-center">
                            <i class="fa-solid fa-lock absolute left-3 text-gray-400"></i>
                            <input id="password" type="password" name="password" placeholder="Password" class="w-full border border-gray-300 pl-10 pr-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <i id="icono-password" class="fa-solid fa-eye absolute right-3 text-gray-400 cursor-pointer"></i>
                        </div>
                        @if (Route::has('password.request'))
                            <div class="flex justify-end">
                                <a href="{{ route('password.request') }}" class="text-xs text-blue-600 hover:underline">
                                    ¿Olvidaste tu contraseña?
                                </a>
                            </div>
                        @endif
                        @error('password')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="flex justify-center"><!-- footer -->
                    <button type="submit" class="text-lg bg-blue-600 hover:bg-blue-500 text-white px-5 py-1.5 rounded-lg">Ingresar al Sistema</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>