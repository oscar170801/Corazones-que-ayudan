<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corazones Que Abrigan - @yield('titulo', 'Inicio')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f6f4ee] text-gray-800 min-h-screen flex flex-col font-sans">

<!-- barra superior verde -->
<header class="bg-[#1b6b43] text-white shadow-sm">
    <div class="max-w-5xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('inicio') }}" class="text-xl font-bold tracking-tight flex items-center gap-2">
            <span>🤍Corazones Que Abrigan</span>
        </a>

        <nav class="flex flex-wrap items-center gap-5 text-sm font-medium">
            <a href="{{ route('inicio') }}" class="hover:underline {{ request()->routeIs('inicio') ? 'underline font-bold' : '' }}">Inicio</a>
            <a href="{{ route('donar') }}" class="hover:underline {{ request()->routeIs('donar') ? 'underline font-bold' : '' }}">Donar</a>
            <a href="{{ route('impacto') }}" class="hover:underline {{ request()->routeIs('impacto') ? 'underline font-bold' : '' }}">Impacto</a>

            @if(session('es_organizador'))
                <a href="{{ route('organizador.panel') }}" class="hover:underline {{ request()->routeIs('organizador.panel') ? 'underline font-bold' : '' }}">Donaciones</a>
                <a href="{{ route('organizador.familias') }}" class="hover:underline {{ request()->routeIs('organizador.familias') ? 'underline font-bold' : '' }}">Familias</a>
                <a href="{{ route('organizador.salir') }}" class="bg-white/15 px-3 py-1 rounded hover:bg-white/25">Salir</a>
            @else
                <a href="{{ route('organizador.login') }}" class="hover:underline {{ request()->routeIs('organizador.login') ? 'underline font-bold' : '' }}">Organizadores</a>
            @endif
        </nav>
    </div>
</header>

<!-- contenido principal -->
<main class="max-w-4xl w-full mx-auto px-4 py-8 flex-1">
    @if(session('mensaje'))
        <div class="mb-5 bg-green-100 border border-green-400 text-green-900 px-4 py-3 rounded">
            {{ session('mensaje') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 bg-red-100 border border-red-400 text-red-900 px-4 py-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    @yield('contenido')
</main>

<footer class="text-center text-xs text-gray-500 py-6">
    Corazones que abrigan · Plataforma de donaciones para apoyar a las familias de nuestra comunidad
</footer>

</body>
</html>
