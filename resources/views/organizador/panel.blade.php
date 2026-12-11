@extends('layout')
@section('titulo', 'Donaciones')
@section('contenido')
    <div class="tarjeta">
        <h2>Donaciones</h2>

        <form method="GET" action="{{ route('organizador.panel') }}">
            <label for="filtro">Filtrar por categoría</label>
            <select id="filtro" name="categoria" onchange="this.form.submit()" style="max-width: 260px;">
                <option value="">Todas</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria }}" @selected($filtro === $categoria)>{{ ucfirst($categoria) }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="tarjeta tabla-scroll">
        <table>
            <tr>
                <th>Fecha</th><th>Donante</th><th>Categoría</th><th>Descripción</th><th>Cant.</th><th>Estado</th><th>Actualizar</th>
            </tr>
            @forelse($donaciones as $donacion)
                <tr>
                    <td>{{ $donacion->created_at->format('d/m/Y') }}</td>
                    <td>{{ $donacion->donante_nombre }}<br><small>{{ $donacion->donante_telefono }}</small></td>
                    <td>{{ ucfirst($donacion->categoria) }}</td>
                    <td>{{ $donacion->descripcion }}</td>
                    <td>{{ $donacion->cantidad }}</td>
                    <td>
                        <span class="etiqueta etiqueta-{{ $donacion->estado }}">{{ ucfirst($donacion->estado) }}</span>
                        @if($donacion->familia)
                            <br><small>{{ $donacion->familia->nombre }}</small>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('organizador.donaciones.actualizar', $donacion) }}">
                            @csrf
                            @method('PATCH')
                            <select name="estado">
                                @foreach($estados as $estado)
                                    <option value="{{ $estado }}" @selected($donacion->estado === $estado)>{{ ucfirst($estado) }}</option>
                                @endforeach
                            </select>
                            <select name="familia_id">
                                <option value="">Sin familia</option>
                                @foreach($familias as $familia)
                                    <option value="{{ $familia->id }}" @selected($donacion->familia_id === $familia->id)>{{ $familia->nombre }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="boton boton-chico">Guardar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Todavía no hay donaciones.</td></tr>
            @endforelse
        </table>
    </div>
@endsection
