@extends('layout')
@section('titulo', 'Organizadores')
@section('contenido')
    <div class="tarjeta" style="max-width: 420px; margin: 0 auto;">
        <h2>Acceso para organizadores</h2>
        <form method="POST" action="{{ route('organizador.login') }}">
            @csrf
            <label for="clave">Clave</label>
            <input type="password" id="clave" name="clave" required>
            <button type="submit" class="boton">Entrar</button>
        </form>
    </div>
@endsection
