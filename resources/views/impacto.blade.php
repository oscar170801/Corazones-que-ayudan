@extends('layout')
@section('titulo', 'Impacto')
@section('contenido')
    <h2>Impacto de las donaciones</h2>

    <div class="cifras">
        <div class="cifra"><span class="numero">{{ $totalDonaciones }}</span>Donaciones registradas</div>
        <div class="cifra"><span class="numero">{{ $totalEntregadas }}</span>Donaciones entregadas</div>
        <div class="cifra"><span class="numero">{{ $familiasAyudadas }}</span>Familias apoyadas</div>
    </div>

    <div class="tarjeta">
        <h3>Artículos recibidos por categoría</h3>
        <div class="tabla-scroll">
            <table>
                <tr><th>Categoría</th><th>Artículos</th></tr>
                @foreach($porCategoria as $categoria => $total)
                    <tr><td>{{ ucfirst($categoria) }}</td><td>{{ $total }}</td></tr>
                @endforeach
            </table>
        </div>
    </div>
@endsection
