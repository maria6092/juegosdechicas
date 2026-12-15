<?php

namespace App\Http\Requests;

use App\Models\Videojuego;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VideojuegoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => [
                'required', 'string', 'max:100',
                // Al editar se ignora el propio registro para no chocar consigo mismo
                Rule::unique('videojuegos', 'nombre')->ignore($this->route('videojuego')),
            ],
            'genero' => ['required', Rule::in(Videojuego::GENEROS)],
            'descripcion' => ['required', 'string', 'max:1000'],
            'precio' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999.99'],
            'max_usuarios' => ['required', 'integer', 'min:1', 'max:1000000'],
            'tipo' => ['required', Rule::in(Videojuego::TIPOS)],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'nombre.unique' => 'Ya existe un videojuego con ese nombre.',
            'nombre.max' => 'El nombre puede tener 100 caracteres como máximo.',
            'descripcion.max' => 'La descripción puede tener 1000 caracteres como máximo.',
            'precio.numeric' => 'El precio debe ser un número (usa punto para los decimales).',
            'precio.decimal' => 'El precio admite como máximo dos decimales.',
            'precio.min' => 'El precio no puede ser negativo.',
            'precio.max' => 'El precio máximo permitido es 999,99.',
            'max_usuarios.integer' => 'Escribe un número entero de usuarios.',
            'max_usuarios.min' => 'Debe haber al menos 1 usuario.',
            'max_usuarios.max' => 'El máximo permitido es 1.000.000 de usuarios.',
            'genero.in' => 'Elige un género de la lista.',
            'tipo.in' => 'El tipo debe ser online o descargable.',
        ];
    }
}
