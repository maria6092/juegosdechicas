@csrf

<div class="campo @error('nombre') campo-error @enderror">
  <label for="nombre">Nombre:</label>
  <input type="text" id="nombre" name="nombre" maxlength="100" value="{{ old('nombre', $videojuego->nombre ?? '') }}" placeholder="Nombre del juego" required>
  @error('nombre') <p class="mensaje-error">{{ $message }}</p> @enderror
</div>

<div class="campo @error('genero') campo-error @enderror">
  <label for="genero">Género:</label>
  <select id="genero" name="genero" required>
    <option value="">-- Elige un género --</option>
    @foreach (\App\Models\Videojuego::GENEROS as $g)
      <option value="{{ $g }}" @selected(old('genero', $videojuego->genero ?? '') === $g)>{{ $g }}</option>
    @endforeach
  </select>
  @error('genero') <p class="mensaje-error">{{ $message }}</p> @enderror
</div>

<div class="campo @error('descripcion') campo-error @enderror">
  <label for="descripcion">Descripción:</label>
  <textarea id="descripcion" name="descripcion" maxlength="1000" placeholder="Cuenta de qué trata el juego" required>{{ old('descripcion', $videojuego->descripcion ?? '') }}</textarea>
  @error('descripcion') <p class="mensaje-error">{{ $message }}</p> @enderror
</div>

<div class="campo @error('precio') campo-error @enderror">
  <label for="precio">Precio (€):</label>
  <input type="number" id="precio" name="precio" step="0.01" min="0" max="999.99" value="{{ old('precio', $videojuego->precio ?? '') }}" placeholder="0.00" required>
  @error('precio') <p class="mensaje-error">{{ $message }}</p> @enderror
</div>

<div class="campo @error('max_usuarios') campo-error @enderror">
  <label for="max_usuarios">Usuarios máx.:</label>
  <input type="number" id="max_usuarios" name="max_usuarios" step="1" min="1" max="1000000" value="{{ old('max_usuarios', $videojuego->max_usuarios ?? '') }}" placeholder="Usuarios concurrentes" required>
  @error('max_usuarios') <p class="mensaje-error">{{ $message }}</p> @enderror
</div>

<div class="campo @error('tipo') campo-error @enderror">
  <label for="tipo">Tipo:</label>
  <select id="tipo" name="tipo" required>
    <option value="">-- Elige el tipo --</option>
    @foreach (\App\Models\Videojuego::TIPOS as $t)
      <option value="{{ $t }}" @selected(old('tipo', $videojuego->tipo ?? '') === $t)>{{ ucfirst($t) }}</option>
    @endforeach
  </select>
  @error('tipo') <p class="mensaje-error">{{ $message }}</p> @enderror
</div>

@if ($errors->any())
  <div class="mensaje-general mensaje-general-error">Revisa los campos marcados antes de continuar.</div>
@endif
