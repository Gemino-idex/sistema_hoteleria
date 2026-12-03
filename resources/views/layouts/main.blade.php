<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Hotel Simple')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="min-h-screen flex"> <!-- Contenedor principal -->

        <aside class="top-0 left-0 h-screen flex flex-col w-50 bg-cyan-950"><!-- sidebar -->
            <div class="text-white flex p-3 items-center gap-2"><!-- logo -->
                <a href="">
                    <img src="{{ asset('imagenes/logo.png') }}" alt="Logo del sistema de hoteleria" width="150" height="300">
                </a>
            </div><!-- fin del logo -->

            <div class="pl-6 mt-4"><!-- menú del sidebar -->
                @include('layouts.partials.menu')
            </div><!-- fin del menú -->

            <!-- Cerrar sesión al fondo -->
            <div class="mt-auto mb-6 px-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-white flex items-center justify-center gap-2 py-2 px-3 rounded-lg hover:bg-red-600/20 hover:text-red-400 transition-colors cursor-pointer">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Cerrar Sesión</span>
                    </button>
                </form>
            </div>
        </aside><!-- fin del sidebar -->
        <div class="flex-1 bg-slate-100"><!-- contenido principal -->
            <div class="bg-cyan-900 p-4 text-white flex items-center px-4">

                <div class="text-lg ml-auto text-right px-6">
                    <i class="fas fa-user"></i> {{ auth()->user()->name }}
                </div>
            </div><!-- fin del encabezado del contenido principal -->
            <div class="p-5"><!-- contenido del contenido principal -->
                @if (session('exito'))
                    <div class="mb-4 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('exito') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <div class="mb-1 flex items-center gap-2 font-semibold">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>Revisa los datos ingresados:</span>
                        </div>
                        <ul class="list-disc pl-8 space-y-0.5">
                            @foreach ($errors->all() as $mensaje)
                                <li>{{ $mensaje }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('contenido')
            </div><!-- fin del contenido del contenido principal -->
        </div><!-- fin del contenido principal -->
    </div> <!-- fin del contenedor principal -->
</body>

</html>