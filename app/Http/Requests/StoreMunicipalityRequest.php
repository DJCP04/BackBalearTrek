<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMunicipalityRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Permitir que cualquier usuario autenticado haga la solicitud
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => ['required', 'string', 'min:3', 'max:255', 'unique:municipalities,name'],
            'island_id' => ['required', 'exists:islands,id'],
            'zone_id'   => ['required', 'exists:zones,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'El nombre del municipio es obligatorio.',
            'name.string'        => 'El nombre debe ser un texto válido.',
            'name.min'           => 'El nombre debe tener al menos 3 caracteres.',
            'name.max'           => 'El nombre no puede superar los 255 caracteres.',
            'name.unique'        => 'Ya existe un municipio con este nombre.',

            'island_id.required' => 'Debes seleccionar una isla.',
            'island_id.exists'   => 'La isla seleccionada no es válida.',

            'zone_id.required'   => 'Debes seleccionar una zona.',
            'zone_id.exists'     => 'La zona seleccionada no es válida.',
        ];
    }
}