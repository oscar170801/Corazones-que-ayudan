@extends('layout')
@section('titulo', 'Donar')
@section('contenido')
    <div class="tarjeta">
        <h2>Registrar una donación</h2>
        <form method="POST" action="{{ route('donar.guardar') }}">
            @csrf
            <div class="fila">
                <div>
                    <label for="donante_nombre">Tu nombre</label>
                    <input type="text" id="donante_nombre" name="donante_nombre" value="{{ old('donante_nombre') }}" required>
                </div>
                <div>
                    <label for="donante_telefono">Teléfono (opcional)</label>
                    <input type="text" id="donante_telefono" name="donante_telefono" value="{{ old('donante_telefono') }}">
                </div>
            </div>

            <div class="fila">
                <div>
                    <label for="categoria">Categoría</label>
                    <select id="categoria" name="categoria" required>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria }}" @selected(old('categoria') === $categoria)>{{ ucfirst($categoria) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="cantidad">Cantidad</label>
                    <input type="number" id="cantidad" name="cantidad" value="{{ old('cantidad', 1) }}" min="1" required>
                </div>
            </div>

            <label for="descripcion">Descripción (ej. "Chamarras para niño talla 8")</label>
            <input type="text" id="descripcion" name="descripcion" value="{{ old('descripcion') }}" required>

            <button type="submit" class="boton">Enviar donación</button>
        </form>
    </div>
@endsection
