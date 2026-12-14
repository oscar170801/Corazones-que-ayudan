@extends('Layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <!-- banner principal -->
    <section class="bg-[#a62c2b] text-white rounded-lg p-8 text-center shadow-sm border-b-4 border-[#1b6b43] mb-6">
        <span class="inline-block bg-[#1b6b43] text-white text-xs uppercase tracking-wider px-3 py-1 rounded-full mb-3">
            🎄Campaña Navideña · Abrigando hogares🎄
        </span>
        <h1 class="text-3xl font-bold mb-2">Juntos llevamos esperanza</h1>
        <p class="text-red-100 text-sm mb-6">
            Dona ropa, juguetes y despensa para las familias que más lo necesitan esta Navidad.
        </p>
        <a href="{{ route('donar') }}"
           class="inline-block bg-[#d99b26] text-gray-900 font-semibold px-6 py-2.5 rounded shadow-sm hover:bg-amber-400">
            Quiero donar
        </a>
    </section>
    <img src="{{ asset('images/inicio.jpeg') }}" alt="Voluntarios organizando donaciones">
    <!-- tarjeta problematica -->
    <section class="bg-white rounded-lg p-6 shadow-sm border border-gray-200 mb-5">
        <h2 class="text-lg font-bold text-[#1b6b43] mb-2">Problemática</h2>
        <p class="text-gray-700 text-sm leading-relaxed">
            Existen familias en situación vulnerable que necesitan apoyo, especialmente durante Navidad y fechas
            especiales.
        </p>
    </section>

    <!-- tarjeta objetivo -->
    <section class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
        <h2 class="text-lg font-bold text-[#1b6b43] mb-2">Objetivo</h2>
        <p class="text-gray-700 text-sm leading-relaxed mb-4">
            Una plataforma digital que facilite la recolección, organización y distribución de donaciones para familias
            en situación vulnerable, fortaleciendo la actividad de la iglesia y facilitando la participación de la
            comunidad.
        </p>
        <a href="{{ route('impacto') }}"
           class="inline-block bg-[#1b6b43] text-white text-sm font-medium px-4 py-2 rounded hover:bg-[#155736]">
            Ver el impacto
        </a>
    </section>
@endsection
