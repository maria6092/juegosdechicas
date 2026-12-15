<?php

namespace Database\Seeders;

use App\Models\Videojuego;
use Illuminate\Database\Seeder;

class VideojuegoSeeder extends Seeder
{
    public function run(): void
    {
        // Se vacía la tabla para que el seeder se pueda repetir sin duplicar datos
        Videojuego::query()->delete();

        // nombre, género, descripción, precio, máx. usuarios, tipo
        $juegos = [
            ['Barbie Beauty Boutique', 'Moda y estilo', 'Gestiona tu propio salón de belleza: peina, maquilla y viste a las clientas de Barbie.', 12.99, 1, 'descargable'],
            ['Barbie and the Three Musketeers', 'Aventura', 'Acompaña a Corinne y a sus amigas mosqueteras en una aventura de espadas, acrobacias y amistad.', 9.99, 1, 'descargable'],
            ['Monster High: La Chica Nueva del Insti', 'Aventura', 'Ayuda a Frankie Stein en su primer día en el instituto Monster High: conoce a sus compañeras y supera los retos del cole.', 19.95, 1, 'descargable'],
            ['Monster High: El Patinaje Laberíntico', 'Deportes', 'Patina a toda velocidad con las alumnas de Monster High por laberintos llenos de obstáculos.', 14.95, 1, 'descargable'],
            ['Disney Princesas: Un Viaje Encantado', 'Aventura', 'Acompaña a las princesas Disney en un viaje por sus mundos mágicos, con misiones y minijuegos.', 9.99, 1, 'descargable'],
            ['Style Boutique', 'Moda y estilo', 'Dirige tu propia boutique: asesora a las clientas, combina looks y sigue las últimas tendencias.', 24.99, 1, 'descargable'],
            ['Animal Crossing: New Leaf', 'Simulación', 'Conviértete en alcaldesa de tu pueblo: decora, haz amigos y visita los pueblos de otros jugadores.', 39.99, 4, 'online'],
            ['Animal Crossing: Happy Home Designer', 'Simulación', 'Diseña casas y espacios a medida para los vecinos de Animal Crossing como arquitecta de interiores.', 34.99, 1, 'descargable'],
            ['Nintendogs (Nintendo DS)', 'Simulación', 'Adopta, cuida y entrena a tu cachorro virtual en Nintendo DS, y sal a pasear con él.', 29.99, 1, 'descargable'],
        ];

        foreach ($juegos as [$nombre, $genero, $descripcion, $precio, $max, $tipo]) {
            Videojuego::create([
                'nombre' => $nombre,
                'genero' => $genero,
                'descripcion' => $descripcion,
                'precio' => $precio,
                'max_usuarios' => $max,
                'tipo' => $tipo,
            ]);
        }
    }
}
