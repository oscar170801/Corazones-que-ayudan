@extends('Layouts.app')

@section('titulo', 'Donar')

@section('contenido')
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200 max-w-xl mx-auto">
        <h1 class="text-xl font-bold text-[#1b6b43] mb-4">Registrar una donación</h1>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-300 text-red-700 p-3 rounded text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('donar.guardar') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tu nombre</label>
                <input type="text" name="donante_nombre" value="{{ old('donante_nombre') }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-[#1b6b43]">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono (opcional)</label>
                <input type="text" name="telefono" value="{{ old('telefono') }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-[#1b6b43]">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Categoría</label>
                <select name="categoria"
                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-white focus:outline-none focus:border-[#1b6b43]">
                    <option value="Ropa">Ropa</option>
                    <option value="Juguetes">Juguetes</option>
                    <option value="Despensa">Despensa</option>
                    <option value="Otros">Otros</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Descripción (ej. "Chamarras para niño talla
                    8")</label>
                <input type="text" name="descripcion" value="{{ old('descripcion') }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-[#1b6b43]">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Cantidad</label>
                <input type="number" name="cantidad" value="{{ old('cantidad', 1) }}" min="1" required
                       class="w-32 border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-[#1b6b43]">
                <img src="{{ asset('images/donar.jpeg') }}" alt="donar">
            </div>

            <button type="submit"
                    class="bg-[#1b6b43] text-white text-sm font-medium px-5 py-2.5 rounded hover:bg-[#155736]">
                Enviar donación
            </button>
        </form>
    </div>
@endsection
