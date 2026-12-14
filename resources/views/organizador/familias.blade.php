@extends('layouts.app')

@section('titulo', 'Familias')

@section('contenido')
    <img src="{{ asset('images/familias.jpeg') }}" alt="familias">
    <!-- formulario de registro -->
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200 mb-6">
        <h1 class="text-xl font-bold text-[#1b6b43] mb-4">Registrar familia beneficiaria</h1>

        <form action="{{ route('organizador.familias.guardar') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nombre de la familia</label>
                    <input type="text" name="nombre" required
                           class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Teléfono</label>
                    <input type="text" name="telefono"
                           class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Dirección</label>
                    <input type="text" name="direccion" required
                           class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Integrantes</label>
                    <input type="number" name="integrantes" value="1" min="1" required
                           class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Notas (necesidades, tallas, etc.)</label>
                <textarea name="notas" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 text-sm"></textarea>
            </div>

            <button type="submit" class="bg-[#1b6b43] text-white text-sm font-medium px-5 py-2 rounded hover:bg-[#155736]">
                Registrar familia
            </button>
        </form>
    </div>

    <!-- lista de familias -->
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200 overflow-x-auto">
        <h2 class="text-base font-bold text-[#1b6b43] mb-4">Familias registradas</h2>

        @if($familias->isEmpty())
            <p class="text-sm text-gray-500">Aún no hay familias registradas.</p>
        @else
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                <tr class="bg-green-50 text-[#1b6b43] border-b border-gray-200">
                    <th class="py-2 px-3">Nombre</th>
                    <th class="py-2 px-3">Teléfono</th>
                    <th class="py-2 px-3">Dirección</th>
                    <th class="py-2 px-3">Integrantes</th>
                    <th class="py-2 px-3">Notas</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @foreach($familias as $fam)
                    <tr>
                        <td class="py-2.5 px-3 font-medium">{{ $fam->nombre }}</td>
                        <td class="py-2.5 px-3">{{ $fam->telefono ?? '-' }}</td>
                        <td class="py-2.5 px-3">{{ $fam->direccion }}</td>
                        <td class="py-2.5 px-3">{{ $fam->integrantes }}</td>
                        <td class="py-2.5 px-3 text-gray-600">{{ $fam->notas ?? '-' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
