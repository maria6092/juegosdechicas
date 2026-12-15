<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Juegosdechicas.com | @yield('titulo')</title>
  <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
  <div class="pagina">

    <header class="cab">
      <a class="cab-logo" href="{{ route('videojuegos.index') }}">
        <div class="gif-slot gif-boton gif-cargado"><img src="{{ asset('img/gifs/gato.gif') }}" alt=""></div>
        <span>
          <span class="cab-nombre">Juegos de chicas.com</span>
          <span class="cab-lema">La página web de los mejores juegos para chicas</span>
        </span>
      </a>
      <div class="gif-slot gif-sticker gif-cargado"><img src="{{ asset('img/gifs/chica.gif') }}" alt=""></div>
    </header>

    <nav class="menu">
      <span class="menu-inactivo" title="Próximamente" aria-disabled="true">Inicio</span>
      <a href="{{ route('videojuegos.index') }}" class="{{ request()->routeIs('videojuegos.index') ? 'menu-activa' : '' }}">Juegos</a>
      <a href="{{ route('videojuegos.create') }}" class="{{ request()->routeIs('videojuegos.create') ? 'menu-activa' : '' }}">Añadir juego</a>
      <span class="menu-inactivo" title="Próximamente" aria-disabled="true">Clasificación</span>
      <span class="menu-inactivo" title="Próximamente" aria-disabled="true">Videos</span>
      <span class="menu-inactivo" title="Próximamente" aria-disabled="true">Amigos</span>
    </nav>

    <div class="marquesina">
      <span>★ ¡Bienvenid@s a juegosdechicas.com!  ★  La MEJOR página web de juegos para chicas  ★</span>
    </div>

    <p class="ruta">@yield('ruta')</p>

    <div class="cuerpo">
      <main class="principal">
        @if (session('ok'))
          <div class="mensaje-general mensaje-general-ok" style="margin:0">{{ session('ok') }}</div>
        @endif

        @yield('contenido')
      </main>
    </div>

    <footer class="pie">
      <div class="gif-slot gif-completo gif-cargado"><img src="{{ asset('img/gifs/linea.gif') }}" alt=""></div>
      <p>Juegos de chicas.com</p>
    </footer>
  </div>
  <script>
  document.querySelectorAll('.desc-texto').forEach(function (el) {
    function alternar() {
      var abierta = el.classList.toggle('abierta');
      el.setAttribute('aria-expanded', abierta);
    }
    el.addEventListener('click', alternar);
    el.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); alternar(); }
    });
  });
</script>
</body>
</html>
