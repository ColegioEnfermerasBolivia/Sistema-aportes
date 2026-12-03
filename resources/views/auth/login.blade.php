<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans">

    <div class="flex min-h-screen">

        {{-- Columna izquierda: imagen --}}
        <div class="relative overflow-hidden w-1/2 lg:block">
            <img
                src="{{ asset('images/enfermera.webp') }}"
                alt="Sistema de Aportes"
                class="absolute inset-0 h-full w-full object-cover"
            >

            {{-- Overlay para oscurecer un poco la imagen --}}
            <div 
                class="absolute inset-0 
                    bg-gradient-to-r 
                    from-white from-0% 
                    via-white/60 via-30% 
                    to-transparent to-70%"
            ></div>

            {{-- Tarjeta de bienvenida --}}
            <div class="absolute bottom-10 left-10 right-10 rounded-2xl border-l-4 border-blue-800 bg-white/90 p-6 backdrop-blur-sm">
                <div class="mb-3 flex h-20 w-20 items-center justify-center rounded-full bg-blue-800 text-white font-bold">
                    SIGACEB
                </div>

                <h2 class="text-2xl font-extrabold leading-tight text-gray-900">
                    Bienvenidos al Nuevo
                    <span class="block text-blue-800">Sistema Integral de Gestión de Afiliadas</span>
                </h2>

                <p class="mt-2 text-sm text-gray-700">
                    Innovación, transparencia y gestión al servicio de la enfermería.
                </p>
            </div>
        </div>

        {{-- Columna derecha: formulario --}}
        <div class="flex w-full items-center justify-center bg-gray-50 px-6 py-12 lg:w-1/2">
            <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-xl">

                {{-- Logo --}}
                <div class="mb-6 text-center">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="CNEB"
                        class="mx-auto mb-3 h-20 w-20"
                    >
                    <h1 class="text-2xl font-extrabold text-blue-900">Colegio de Enfermeras de Bolivia</h1>
                    <p class="text-sm text-gray-600">Sistema Integral de Gestión de Afiliadas</p>
                </div>

                {{-- Aviso de credenciales incorrectas --}}
                @if ($errors->any())
                    <div class="mb-5 flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <span class="mt-0.5">⚠</span>
                        <div>
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="/login" class="space-y-5">
                    @csrf

                    {{-- Usuario --}}
                    <div>
                        <label for="username" class="mb-1 block text-sm font-semibold text-gray-700">
                            Usuario
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                                🪪
                            </span>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                placeholder="usuario"
                                required
                                class="w-full rounded-lg border border-gray-300 bg-gray-50 py-3 pl-10 pr-4 text-sm text-gray-900 placeholder-gray-400 focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                            >
                        </div>
                    </div>

                    {{-- Contraseña --}}
                    <div>
                        <label for="password" class="mb-1 block text-sm font-semibold text-gray-700">
                            Contraseña
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                                🔒
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="••••••••"
                                required
                                class="w-full rounded-lg border border-gray-300 bg-gray-50 py-3 pl-10 pr-4 text-sm text-gray-900 placeholder-gray-400 focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                            >
                        </div>
                    </div>

                    {{-- Recordar datos / Olvidaste tu contraseña --}}
                    <div class="flex items-center justify-between text-sm">
                        <a href="#" id="forgot-password" class="font-medium text-blue-700 hover:underline">
                            ¿Olvidaste tu contraseña?
                        </a>
                    </div>

                    {{-- Botón --}}
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-blue-700 to-blue-500 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/30 transition hover:from-blue-800 hover:to-blue-600 hover:cursor-pointer"
                    >
                        Ingresar al Portal →
                    </button>
                </form>
            </div>
        </div>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.getElementById('forgot-password')?.addEventListener('click', (event) => {
            event.preventDefault();

            Swal.fire({
                icon: 'info',
                title: '¿Olvidaste tu contraseña?',
                text: 'Comunícate con el administrador.',
                confirmButtonText: 'Aceptar',
            });
        });
    </script>

    @if (session('login_error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Credenciales incorrectas',
                text: 'Verifica tu usuario y contraseña e inténtalo nuevamente.',
                confirmButtonText: 'Aceptar',
            });
        </script>
    @endif

</body>
</html>