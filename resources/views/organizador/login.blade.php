@extends('layouts.app')

@section('titulo', 'Acceso Organizadores')

@section('contenido')
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200 max-w-sm mx-auto">
        <h1 class="text-xl font-bold text-[#1b6b43] mb-4">Acceso Organizadores</h1>

        <form action="{{ route('organizador.entrar') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Clave de acceso</label>
                <input type="password" name="clave" required placeholder="Ingresa la clave"
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-[#1b6b43]">
            </div>
            <img src="{{ asset('images/organizadores.jpeg') }}" alt="Voluntarios organizando donaciones">

            <button type="submit" class="w-full bg-[#1b6b43] text-white text-sm font-medium py-2 rounded hover:bg-[#155736]">
                Entrar
            </button>
        </form>
    </div>
@endsection
