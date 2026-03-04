<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInterestingPlaceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Permitir que el usuario haga esta petición
    }

    public function rules(): array
    {
        $placeId = $this->route('place'); // Obtiene el ID del lugar de la ruta

        return [
            'name'            => [
                'required',
                'string',
                'min:3',
                'max:255',
                Rule::unique('interesting_places', 'name')->ignore($placeId),
            ],

            'latitude'        => ['required', 'numeric', 'between:-90,90'],
            'longitude'       => ['required', 'numeric', 'between:-180,180'],
            'place_type_id'   => ['required', 'exists:place_types,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'           => 'El nombre del lugar es obligatorio.',
            'name.string'             => 'El nombre debe ser un texto válido.',
            'name.min'                => 'El nombre debe tener al menos 3 caracteres.',
            'name.max'                => 'El nombre no puede superar los 255 caracteres.',
            'name.unique'             => 'Ya existe un lugar de interés con este nombre.',



            'latitude.required'       => 'La latitud es obligatoria.',
            'latitude.numeric'        => 'La latitud debe ser un número.',
            'latitude.between'        => 'La latitud debe estar entre -90 y 90.',

            'longitude.required'      => 'La longitud es obligatoria.',
            'longitude.numeric'       => 'La longitud debe ser un número.',
            'longitude.between'       => 'La longitud debe estar entre -180 y 180.',

            'place_type_id.required'  => 'Debe seleccionar un tipo de lugar.',
            'place_type_id.exists'    => 'El tipo de lugar seleccionado no existe.',
        ];
    }
}