<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMeetingRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para hacer esta request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para crear una quedada.
     */
    public function rules(): array
    {
        return [
            'day' => [
                'required',
                'date',
                'date_format:Y-m-d',
            ],
            'time' => [
                'required',
            ],
            'user_id' => [
                'required',
                'exists:users,id',
            ],
            'trek_id' => [
                'required',
                'exists:treks,id',
            ],
            'appDateIni' => [
                'required',
                'date',
            ],
            'appDateEnd' => [
                'required',
                'date',
                'after_or_equal:appDateIni',
            ],
        ];
    }

    /**
     * Mensajes personalizados de error.
     */
    public function messages(): array
    {
        return [
            'day.required' => 'Debes indicar el día de la quedada.',
            'day.date' => 'El día debe ser una fecha válida.',
            'day.date_format' => 'El formato de fecha debe ser Año-Mes-Día.',

            'time.required' => 'Debes indicar la hora de la quedada.',

            'user_id.required' => 'Debes seleccionar un monitor/guía.',
            'user_id.exists' => 'El monitor seleccionado no existe en nuestra base de datos.',

            'trek_id.required' => 'Debes seleccionar una excursión.',
            'trek_id.exists' => 'La ruta seleccionada no es válida.',

            'appDateIni.required' => 'Debes indicar la fecha de inicio de inscripción.',
            'appDateIni.date' => 'La fecha de inicio debe ser válida.',

            'appDateEnd.required' => 'Debes indicar la fecha de fin de inscripción.',
            'appDateEnd.date' => 'La fecha de fin debe ser válida.',
            'appDateEnd.after_or_equal' => 'La fecha de finalización no puede ser anterior a la fecha de inicio.',
        ];
    }
}