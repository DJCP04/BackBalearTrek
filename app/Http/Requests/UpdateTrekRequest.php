<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTrekRequest extends FormRequest
{
    /**
     * Permitimos el acceso al request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación solo para el nombre.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'municipality_id' => 'required|string|max:100',

        ];
    }

    /**
     * Mensajes personalizados (opcional, pero recomendado).
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre de la excursión es obligatorio.',
            'name.max' => 'El nombre no puede tener más de 100 caracteres.',
            'municipality.required' => 'El municipio de la excursión es obligatorio.',

        ];
    }
}