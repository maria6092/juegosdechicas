<?php

namespace App\Http\Controllers;

use App\Http\Requests\VideojuegoRequest;
use App\Models\Videojuego;
use Illuminate\Http\Request;

class VideojuegoController extends Controller
{
    /** LISTAR (con búsqueda por nombre, filtro por tipo y paginación) */
    public function index(Request $request)
    {
        $consulta = Videojuego::query();

        $buscar = trim((string) $request->query('buscar', ''));
        if ($buscar !== '') {
            $consulta->where('nombre', 'like', '%' . $buscar . '%');
        }

        $tipo = $request->query('tipo');
        if (in_array($tipo, Videojuego::TIPOS, true)) {
            $consulta->where('tipo', $tipo);
        }

        $videojuegos = $consulta->orderBy('nombre')->paginate(8)->withQueryString();
        $total = Videojuego::count();

        return view('videojuegos.index', compact('videojuegos', 'total', 'buscar', 'tipo'));
    }

    /** CREAR: formulario */
    public function create()
    {
        return view('videojuegos.create');
    }

    /** CREAR: guardar */
    public function store(VideojuegoRequest $request)
    {
        $videojuego = Videojuego::create($request->validated());

        return redirect()->route('videojuegos.index')
            ->with('ok', 'Videojuego «' . $videojuego->nombre . '» creado correctamente.');
    }

    /** ACTUALIZAR: formulario */
    public function edit(Videojuego $videojuego)
    {
        return view('videojuegos.edit', compact('videojuego'));
    }

    /** ACTUALIZAR: guardar */
    public function update(VideojuegoRequest $request, Videojuego $videojuego)
    {
        $videojuego->update($request->validated());

        return redirect()->route('videojuegos.index')
            ->with('ok', 'Videojuego «' . $videojuego->nombre . '» actualizado correctamente.');
    }

    /** ELIMINAR */
    public function destroy(Videojuego $videojuego)
    {
        $nombre = $videojuego->nombre;
        $videojuego->delete();

        return redirect()->route('videojuegos.index')
            ->with('ok', 'Videojuego «' . $nombre . '» eliminado.');
    }
}
