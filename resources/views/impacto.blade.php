@extends('Layouts.app')

@section('titulo', 'Impacto')

@section('contenido')
    <h1 class="text-xl font-bold text-[#1b6b43] mb-5">Impacto de las donaciones</h1>

    <!-- 3 tarjetas de resumen -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg p-5 text-center shadow-sm border border-gray-200 border-t-4 border-t-[#1b6b43]">
            <div class="text-3xl font-bold text-[#1b6b43]">{{ $totalRegistradas }}</div>
            <div class="text-xs text-gray-600 mt-1">Donaciones registradas</div>
        </div>

        <div class="bg-white rounded-lg p-5 text-center shadow-sm border border-gray-200 border-t-4 border-t-[#a62c2b]">
            <div class="text-3xl font-bold text-[#1b6b43]">{{ $totalEntregadas }}</div>
            <div class="text-xs text-gray-600 mt-1">Donaciones entregadas</div>
        </div>

        <div class="bg-white rounded-lg p-5 text-center shadow-sm border border-gray-200 border-t-4 border-t-[#a62c2b]">
            <div class="text-3xl font-bold text-[#1b6b43]">{{ $familiasApoyadas }}</div>
            <div class="text-xs text-gray-600 mt-1">Familias apoyadas</div>
        </div>
    </div>

    <!-- tabla por categoria -->
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
        <h2 class="text-base font-bold text-[#1b6b43] mb-4">Artículos recibidos por categoría</h2>

        <table class="w-full text-left border-collapse text-sm">
            <thead>
            <tr class="bg-green-50 text-[#1b6b43] border-b border-gray-200">
                <th class="py-2.5 px-3">Categoría</th>
                <th class="py-2.5 px-3">Artículos</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            @foreach($porCategoria as $categoria => $cantidad)
                <tr>
                    <td class="py-2.5 px-3">{{ $categoria }}</td>
                    <td class="py-2.5 px-3 font-medium">{{ $cantidad }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <img src="{{ asset('images/impacto.jpeg') }}" alt="impacto">
    </div>
@endsection
