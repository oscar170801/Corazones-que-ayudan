@extends('layout')
@section('titulo', 'Donar')
@section('contenido')
    @php
        $iconos = ['ropa' => '🧥', 'juguetes' => '🧸', 'despensa' => '🥫', 'otros' => '💝'];
    @endphp

    <div class="banda-donar">
        <span class="banda-icono" aria-hidden="true">🎁</span>
        <div>
            <h2>Haz tu donación navideña</h2>
            <p>Cada regalo que registras llega a una familia de nuestra comunidad.</p>
        </div>
    </div>

    <div class="donar-grid">
        <div class="tarjeta tarjeta-navidad">
            <h2>Registrar una donación</h2>
            <form method="POST" action="{{ route('donar.guardar') }}">
                @csrf

                <label>¿Qué quieres donar?</label>
                <div class="opciones-categoria">
                    @foreach($categorias as $categoria)
                        <label class="opcion">
                            <input type="radio" name="categoria" value="{{ $categoria }}"
                                   @checked(old('categoria', $categorias[0]) === $categoria) required>
                            <span>
                                <span class="opcion-icono">{{ $iconos[$categoria] ?? '🎁' }}</span>
                                {{ ucfirst($categoria) }}
                            </span>
                        </label>
                    @endforeach
                </div>

                <div class="fila">
                    <div style="flex: 3 1 260px;">
                        <label for="descripcion">Descripción</label>
                        <input type="text" id="descripcion" name="descripcion" value="{{ old('descripcion') }}"
                               placeholder='Ej. "Chamarras para niño talla 8"' required>
                    </div>
                    <div style="flex: 1 1 110px;">
                        <label for="cantidad">Cantidad</label>
                        <input type="number" id="cantidad" name="cantidad" value="{{ old('cantidad', 1) }}" min="1" required>
                    </div>
                </div>

                <div class="fila">
                    <div>
                        <label for="donante_nombre">Tu nombre</label>
                        <input type="text" id="donante_nombre" name="donante_nombre" value="{{ old('donante_nombre') }}"
                               placeholder="Ej. María López" required>
                    </div>
                    <div>
                        <label for="donante_telefono">Teléfono <small>(opcional)</small></label>
                        <input type="text" id="donante_telefono" name="donante_telefono" value="{{ old('donante_telefono') }}"
                               placeholder="Para avisarte cuando se entregue">
                    </div>
                </div>

                <button type="submit" class="boton boton-dorado">🎄 Enviar donación</button>
            </form>
        </div>

        <aside class="tarjeta panel-pasos">
            <h3>¿Cómo funciona?</h3>
            <ol class="pasos">
                <li><strong>Registra</strong> lo que vas a donar en este formulario.</li>
                <li><strong>Entrégalo</strong> en la iglesia con los organizadores.</li>
                <li><strong>Lo asignamos</strong> a una familia según sus necesidades.</li>
                <li><strong>Mira el impacto</strong> cuando llegue a su destino.</li>
            </ol>
            <p class="nota">⭐ Ropa en buen estado, juguetes nuevos o seminuevos y despensa no perecedera.</p>
        </aside>
    </div>
@endsection
