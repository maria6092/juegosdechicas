@extends('layouts.app')

@section('titulo', 'Catálogo de juegos')
@section('ruta', 'Inicio > Juegos > Catálogo')

@section('contenido')
<section class="ventana">
  <div class="ventana-barra">
    <h1>Catálogo de videojuegos</h1>
    <span class="ventana-botones"><i>_</i><i>&#9633;</i><i>x</i></span>
  </div>
  <div class="ventana-cuerpo">

    <div class="barra-herramientas">
      <form method="GET" action="{{ route('videojuegos.index') }}">
        <input type="text" name="buscar" aria-label="Buscar por nombre" value="{{ $buscar }}" placeholder="Buscar por nombre...">
        <select name="tipo" aria-label="Tipo">
          <option value="">Todos los tipos</option>
          @foreach (\App\Models\Videojuego::TIPOS as $t)
            <option value="{{ $t }}" @selected($tipo === $t)>{{ ucfirst($t) }}</option>
          @endforeach
        </select>
        <button type="submit" class="boton-peq">Filtrar</button>
        @if ($buscar !== '' || $tipo)
          <a href="{{ route('videojuegos.index') }}" class="boton-peq boton-sec">Limpiar</a>
        @endif
      </form>
      <a href="{{ route('videojuegos.create') }}" class="boton-peq">+ Añadir juego</a>
    </div>

    @if ($videojuegos->isEmpty())
      <p class="vacio">No hay videojuegos que mostrar.</p>
    @else
      <div class="tabla-envoltorio">
        <table class="tabla">
          <thead>
            <tr>
              <th>Juego</th>
              <th class="oculta-movil">Género</th>
              <th>Descripción</th>
              <th class="num">Precio</th>
              <th class="num oculta-movil">Máx. usuarios</th>
              <th>Tipo</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($videojuegos as $v)
              <tr class="fila">
                <td><strong class="nick">{{ $v->nombre }}</strong></td>
                <td class="oculta-movil">{{ $v->genero }}</td>
                <td class="desc"><span class="desc-texto" role="button" tabindex="0" aria-expanded="false" title="Haz clic para ver la descripción completa">{{ $v->descripcion }}</span></td>
                <td class="num">{{ $v->precio == 0 ? 'Gratis' : number_format($v->precio, 2, ',', '.') . ' €' }}</td>
                <td class="num oculta-movil">{{ number_format($v->max_usuarios, 0, ',', '.') }}</td>
                <td><span class="etiqueta etiqueta-{{ $v->tipo }}">{{ ucfirst($v->tipo) }}</span></td>
                <td>
                  <div class="acciones">
                    <a href="{{ route('videojuegos.edit', $v) }}" class="boton-peq boton-sec">Editar</a>
                    <form method="POST" action="{{ route('videojuegos.destroy', $v) }}"
                          data-confirmar="¿Eliminar «{{ $v->nombre }}»? Esta acción no se puede deshacer.">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="boton-peq boton-peligro">Eliminar</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="paginacion">
        @if ($videojuegos->previousPageUrl())
          <a href="{{ $videojuegos->previousPageUrl() }}" class="boton-peq boton-sec">« Anterior</a>
        @endif
        <span>Página {{ $videojuegos->currentPage() }} de {{ $videojuegos->lastPage() }} ({{ $videojuegos->total() }} resultados)</span>
        @if ($videojuegos->nextPageUrl())
          <a href="{{ $videojuegos->nextPageUrl() }}" class="boton-peq boton-sec">Siguiente »</a>
        @endif
      </div>
    @endif

  </div>
</section>
@endsection
