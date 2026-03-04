<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMunicipalityRequest extends FormRequest
{
    /**
     * Permitir que el usuario use el formulario.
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
            'name'      => 'required|string|min:5|max:255',
            'island_id' => 'required|exists:islands,id',
            'zone_id'   => 'required|exists:zones,id',
        ];
    }

    /**
     * Mensajes personalizados en español.
     */
    public function messages(): array
    {
        return [
            'name.required'      => 'El nombre del municipio es obligatorio.',
            'name.min'           => 'El nombre del municipio debe tener al menos 5 caracteres.',
            'name.max'           => 'El nombre del municipio no puede exceder los 255 caracteres.',
            'island_id.required' => 'Debes seleccionar una isla.',
            'island_id.exists'   => 'La isla seleccionada no es válida.',
            'zone_id.required'   => 'Debes seleccionar una zona.',
            'zone_id.exists'     => 'La zona seleccionada no es válida.',
        ];
    }
}