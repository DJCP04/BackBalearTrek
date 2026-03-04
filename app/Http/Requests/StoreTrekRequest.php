<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrekRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Permite que cualquier usuario autorizado haga la petición
    }

    public function rules(): array
    {
        return [
            'regNumber'       => 'required|string|max:20|unique:treks,regNumber',
            'name'            => 'required|string|min:3|max:255|unique:treks,name',
            'municipality_id' => 'required|exists:municipalities,id',
        ];
    }

    public function messages(): array
    {
        return [
            'regNumber.required'       => 'El número de registro es obligatorio.',
            'regNumber.string'         => 'El número de registro debe ser un texto válido.',
            'regNumber.max'            => 'El número de registro no puede superar los 20 caracteres.',
            'regNumber.unique'         => 'Ya existe una excursión con este número de registro.',

            'name.required'            => 'El nombre de la excursión es obligatorio.',
            'name.string'              => 'El nombre debe ser un texto válido.',
            'name.min'                 => 'El nombre debe tener al menos 3 caracteres.',
            'name.max'                 => 'El nombre no puede superar los 255 caracteres.',
            'name.unique'              => 'Ya existe una excursión con este nombre.',

            'municipality_id.required' => 'Debes seleccionar un municipio.',
            'municipality_id.exists'   => 'El municipio seleccionado no es válido.',
        ];
    }
}