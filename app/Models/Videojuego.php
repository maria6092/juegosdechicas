<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Videojuego extends Model
{
    public const TIPOS = ['online', 'descargable'];

    public const GENEROS = [
        'Acción', 'Aventura', 'Moda y estilo', 'Puzzle', 'Simulación',
        'Estrategia', 'Deportes', 'Rol', 'Otro',
    ];

    protected $table = 'videojuegos';

    protected $fillable = [
        'nombre', 'genero', 'descripcion', 'precio', 'max_usuarios', 'tipo',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'max_usuarios' => 'integer',
    ];
}
