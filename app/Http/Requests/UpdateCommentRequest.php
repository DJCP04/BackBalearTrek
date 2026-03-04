<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCommentRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación.
     */
    public function rules(): array
    {
        return [

            // Comentario obligatorio
            'comment' => 'required|string|min:3|max:1000',
            'name' => 'required|string|min:3|max:1000',
            // Estado obligatorio (y = activo, n = inactivo)
            'status' => 'required|in:y,n',


        ];
    }

    /**
     * Mensajes personalizados.
     */
    public function messages(): array
    {
        return [

            'comment.required' => 'El contenido del comentario no puede estar vacío.',
            'comment.min' => 'El comentario es demasiado corto.',
            'comment.max' => 'El comentario es demasiado largo.',

            'name.required' => 'El usuario no puede estar vacío.',
            'name.min' => 'El usuario es demasiado corto.',
            'name.max' => 'El usuario es demasiado largo.',

            'status.required' => 'Debes seleccionar un estado.',
            'status.in' => 'El estado no es válido.',

        ];
    }
}
