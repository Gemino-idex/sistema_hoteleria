<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

trait ValidaEnEspanol
{
    /**
     * Valida con mensajes en español (el proyecto no trae archivos de idioma).
     *
     * @param  array<string, mixed>  $rules
     * @param  array<string, string>  $attributes  Nombres legibles de los campos
     * @param  array<string, string>  $messages  Mensajes propios que tienen prioridad
     * @return array<string, mixed>
     */
    protected function validarES(Request $request, array $rules, array $attributes = [], array $messages = []): array
    {
        return $request->validate($rules, $messages + [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'numeric' => 'El campo :attribute debe ser un número.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'date' => 'El campo :attribute no es una fecha válida.',
            'before_or_equal' => 'El campo :attribute no puede ser posterior a hoy.',
            'exists' => 'El valor elegido en :attribute no es válido.',
            'in' => 'El valor elegido en :attribute no es válido.',
            'regex' => 'El formato del campo :attribute no es válido.',
            'unique' => 'El valor de :attribute ya está registrado.',
            'min.numeric' => 'El campo :attribute debe ser como mínimo :min.',
            'max.numeric' => 'El campo :attribute no puede ser mayor que :max.',
            'max.string' => 'El campo :attribute no puede tener más de :max caracteres.',
        ], $attributes);
    }
}
