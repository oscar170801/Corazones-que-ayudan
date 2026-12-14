@extends('layout')
@section('titulo', 'Inicio')
@section('contenido')
    <div class="portada">

        <span class="sello">Navidad {{ date('Y') }}</span>
        <h2>Juntos llevamos esperanza</h2>
        <p>Dona ropa, juguetes y despensa para que ninguna familia se quede sin Navidad.</p>
        <a class="boton boton-dorado" href="{{ route('donar') }}">🎁 Quiero donar</a>
    </div>

    <div class="categorias" aria-label="Qué puedes donar">
        <div class="categoria"><span class="icono">🧥</span>Ropa</div>
        <div class="categoria"><span class="icono">🧸</span>Juguetes</div>
        <div class="categoria"><span class="icono">🥫</span>Despensa</div>
        <div class="categoria"><span class="icono">💝</span>Otros</div>
    </div>

    <div class="tarjeta tarjeta-navidad">
        <h2>Problemática</h2>
        <p>Existen familias en situación vulnerable que necesitan apoyo, especialmente durante Navidad y fechas especiales.</p>
    </div>

    <div class="tarjeta tarjeta-navidad">
        <h2>Objetivo</h2>
        <p>Una plataforma digital que facilite la recolección, organización y distribución de donaciones
            para familias en situación vulnerable, fortaleciendo la actividad de la iglesia y facilitando
            la participación de la comunidad.</p>
        <a class="boton" href="{{ route('impacto') }}">Ver el impacto</a>
    </div>
@endsection
