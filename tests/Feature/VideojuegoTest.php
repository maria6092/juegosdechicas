<?php

namespace Tests\Feature;

use App\Models\Videojuego;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideojuegoTest extends TestCase
{
    use RefreshDatabase;

    private array $datos = [
        'nombre' => 'Juego de prueba',
        'genero' => 'Puzzle',
        'descripcion' => 'Descripción de prueba',
        'precio' => 9.99,
        'max_usuarios' => 4,
        'tipo' => 'online',
    ];

    public function test_crear_listar_actualizar_y_eliminar(): void
    {
        $this->post('/videojuegos', $this->datos)->assertRedirect('/videojuegos');
        $juego = Videojuego::firstOrFail();

        $this->get('/videojuegos')->assertOk()->assertSee('Juego de prueba');

        $this->put("/videojuegos/{$juego->id}", [...$this->datos, 'precio' => 5])
            ->assertSessionHasNoErrors();
        $this->assertEquals(5, $juego->fresh()->precio);

        $this->delete("/videojuegos/{$juego->id}");
        $this->assertDatabaseCount('videojuegos', 0);
    }

    public function test_no_acepta_un_tipo_no_valido(): void
    {
        $this->post('/videojuegos', [...$this->datos, 'tipo' => 'fisico'])
            ->assertSessionHasErrors('tipo');
    }
}
