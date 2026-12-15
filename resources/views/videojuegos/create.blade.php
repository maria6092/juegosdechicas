@extends('layouts.app')

@section('titulo', 'Añadir juego')
@section('ruta', 'Inicio > Juegos > Añadir juego')

@section('contenido')
<section class="ventana">
  <div class="ventana-barra">
    <h1>Añadir videojuego</h1>
    <span class="ventana-botones"><i>_</i><i>&#9633;</i><i>x</i></span>
  </div>
  <div class="ventana-cuerpo">
    <form method="POST" action="{{ route('videojuegos.store') }}" novalidate>
      @include('videojuegos._formulario')
      <button type="submit" class="boton">Guardar juego</button>
    </form>
    <p class="enlace-extra"><a href="{{ route('videojuegos.index') }}">Volver al catálogo</a></p>
  </div>
</section>
@endsection
