@extends('layouts.app')

@section('titulo', 'Editar juego')
@section('ruta', 'Inicio > Juegos > Editar > ' . $videojuego->nombre)

@section('contenido')
<section class="ventana">
  <div class="ventana-barra">
    <h1>Editar «{{ $videojuego->nombre }}»</h1>
    <span class="ventana-botones"><i>_</i><i>&#9633;</i><i>x</i></span>
  </div>
  <div class="ventana-cuerpo">
    <form method="POST" action="{{ route('videojuegos.update', $videojuego) }}" novalidate>
      @method('PUT')
      @include('videojuegos._formulario')
      <button type="submit" class="boton">Guardar cambios</button>
    </form>
    <p class="enlace-extra"><a href="{{ route('videojuegos.index') }}">Volver al catálogo</a></p>
  </div>
</section>
@endsection
