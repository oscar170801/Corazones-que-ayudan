@extends('layouts.app')

@section('titulo', 'Donaciones')

@section('contenido')
    <img src="{{ asset('images/organizacion.jpeg') }}" alt="organizacion">
    <!-- filtro -->
    <div class="bg-white rounded-lg p-5 shadow-sm border border-gray-200 mb-5">
        <h1 class="text-xl font-bold text-[#1b6b43] mb-3">Donaciones</h1>

        <form method="GET" action="{{ route('organizador.panel') }}" class="max-w-xs">
            <label class="block text-xs font-medium text-gray-600 mb-1">Filtrar por categoría</label>
            <select name="categoria" onchange="this.form.submit()"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-white">
                <option value="Todas" {{ ($categoria ?? 'Todas') == 'Todas' ? 'selected' : '' }}>Todas</option>
                <option value="Ropa" {{ ($categoria ?? '') == 'Ropa' ? 'selected' : '' }}>Ropa</option>
                <option value="Juguetes" {{ ($categoria ?? '') == 'Juguetes' ? 'selected' : '' }}>Juguetes</option>
                <option value="Despensa" {{ ($categoria ?? '') == 'Despensa' ? 'selected' : '' }}>Despensa</option>
                <option value="Otros" {{ ($categoria ?? '') == 'Otros' ? 'selected' : '' }}>Otros</option>
            </select>
        </form>
    </div>

    <!-- tabla de donaciones -->
    <div class="bg-white rounded-lg p-5 shadow-sm border border-gray-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
            <tr class="bg-green-50 text-[#1b6b43] border-b border-gray-200">
                <th class="py-2.5 px-2">Fecha</th>
                <th class="py-2.5 px-2">Donante</th>
                <th class="py-2.5 px-2">Categoría</th>
                <th class="py-2.5 px-2">Descripción</th>
                <th class="py-2.5 px-2">Cant.</th>
                <th class="py-2.5 px-2">Estado</th>
                <th class="py-2.5 px-2">Actualizar</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            @forelse($donaciones as $donacion)
                <tr class="align-top">
                    <td class="py-3 px-2 text-xs text-gray-600">{{ $donacion->created_at->format('d/m/Y') }}</td>
                    <td class="py-3 px-2">
                        <div class="font-medium">{{ $donacion->donante_nombre }}</div>
                        @if($donacion->telefono)
                            <div class="text-xs text-gray-500">{{ $donacion->telefono }}</div>
                        @endif
                    </td>
                    <td class="py-3 px-2">{{ $donacion->categoria }}</td>
                    <td class="py-3 px-2">{{ $donacion->descripcion }}</td>
                    <td class="py-3 px-2">{{ $donacion->cantidad }}</td>
                    <td class="py-3 px-2">
                            <span class="px-2 py-0.5 rounded text-xs {{ $donacion->estado == 'Entregada' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $donacion->estado }}
                            </span>
                    </td>
                    <td class="py-3 px-2">
                        <form action="{{ route('donacion.actualizar', $donacion->id) }}" method="POST" class="space-y-2">
                            @csrf
                            <div class="flex flex-wrap gap-1.5">
                                <select name="estado" class="border border-gray-300 rounded px-2 py-1 text-xs bg-white">
                                    <option value="Pendiente" {{ $donacion->estado == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="Entregada" {{ $donacion->estado == 'Entregada' ? 'selected' : '' }}>Entregada</option>
                                </select>

                                <select name="familia_id" class="border border-gray-300 rounded px-2 py-1 text-xs bg-white">
                                    <option value="">Sin familia</option>
                                    @foreach($familias as $fam)
                                        <option value="{{ $fam->id }}" {{ $donacion->familia_id == $fam->id ? 'selected' : '' }}>
                                            {{ $fam->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="bg-[#1b6b43] text-white text-xs px-3 py-1 rounded hover:bg-[#155736]">
                                Guardar
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-4 text-center text-gray-500">No hay donaciones registradas.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
