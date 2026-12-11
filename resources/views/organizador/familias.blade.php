@extends('layout')
@section('titulo', 'Familias')
@section('contenido')
    <div class="tarjeta">
        <h2>Registrar familia beneficiaria</h2>
        <form method="POST" action="{{ route('organizador.familias.guardar') }}">
            @csrf
            <div class="fila">
                <div>
                    <label for="nombre">Nombre de la familia</label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                </div>
                <div>
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" value="{{ old('telefono') }}">
                </div>
            </div>

            <div class="fila">
                <div>
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}">
                </div>
                <div>
                    <label for="integrantes">Integrantes</label>
                    <input type="number" id="integrantes" name="integrantes" value="{{ old('integrantes', 1) }}" min="1" required>
                </div>
            </div>

            <label for="notas">Notas (necesidades, tallas, etc.)</label>
            <textarea id="notas" name="notas" rows="3">{{ old('notas') }}</textarea>

            <button type="submit" class="boton">Registrar familia</button>
        </form>
    </div>

    <div class="tarjeta tabla-scroll">
        <h3>Familias registradas</h3>
        <table>
            <tr><th>Nombre</th><th>Teléfono</th><th>Dirección</th><th>Integrantes</th><th>Notas</th><th></th></tr>
            @forelse($familias as $familia)
                <tr>
                    <td>{{ $familia->nombre }}</td>
                    <td>{{ $familia->telefono }}</td>
                    <td>{{ $familia->direccion }}</td>
                    <td>{{ $familia->integrantes }}</td>
                    <td>{{ $familia->notas }}</td>
                    <td>
                        <form method="POST" action="{{ route('organizador.familias.eliminar', $familia) }}"
                              onsubmit="return confirm('¿Eliminar esta familia?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="boton boton-peligro">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Aún no hay familias registradas.</td></tr>
            @endforelse
        </table>
    </div>
@endsection
