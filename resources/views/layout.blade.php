<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Corazones Que Abrigan - @yield('titulo')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

{{-- Nieve que cae (solo decoración) --}}
<div class="nieve" aria-hidden="true">
    @for ($i = 0; $i < 40; $i++)
        <i style="--x: {{ rand(0, 100) }}%; --t: {{ rand(5, 7) }}px; --dur: {{ rand(9, 18) }}s; --ret: -{{ rand(0, 18) }}s; --mov: {{ rand(-40, 40) }}px;"></i>
    @endfor
</div>

<header class="encabezado">
    <a class="logo" href="{{ route('inicio') }}"><span class="estrella">★</span> Corazones Que Abrigan</a>
    <nav class="menu">
        <a href="{{ route('inicio') }}">Inicio</a>
        <a href="{{ route('donar') }}">Donar</a>
        <a href="{{ route('impacto') }}">Impacto</a>
        @if(session('es_organizador'))
            <a href="{{ route('organizador.panel') }}">Donaciones</a>
            <a href="{{ route('organizador.familias') }}">Familias</a>
            <form method="POST" action="{{ route('organizador.salir') }}">
                @csrf
                <button type="submit">Salir</button>
            </form>
        @else
            <a href="{{ route('organizador.login.form') }}">Organizadores</a>
        @endif
    </nav>
</header>


<main class="contenido">
    @if(session('ok'))
        <div class="aviso aviso-ok">{{ session('ok') }}</div>
    @endif

    @if($errors->any())
        <div class="aviso aviso-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('contenido')
</main>

<footer class="pie">
    <p class="pie-navidad">¡Feliz Navidad y próspero Año Nuevo!</p>
    <p>Corazones que abrigan · Plataforma de donaciones para apoyar a las familias de nuestra comunidad</p>
</footer>
</body>
</html>
