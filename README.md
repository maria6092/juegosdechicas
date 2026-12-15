# Juegosdechicas.com - Práctica 4

CRUD de videojuegos en Laravel (Aplicaciones para la Web, USAL).

## Puesta en marcha
Requisitos: PHP (la versión que indica composer.json), Composer y MySQL/MariaDB.

1. `composer install`
2. Copiar `.env.example` como `.env`
3. `php artisan key:generate`
4. Importar `database/videojuegos.sql` (crea la base de datos, la tabla y datos de ejemplo)
5. `php artisan serve` y abrir http://localhost:8000

## Base de datos (.env)

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=juegosdechicas
    DB_USERNAME=root
    DB_PASSWORD=

Alternativa al paso 4: crear la base de datos vacía y ejecutar `php artisan migrate --seed`.

## Pruebas
`php artisan test`
