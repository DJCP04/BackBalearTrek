<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMeetingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
{
    return [
        'day' => [
            'required', 
            'date', 
            'date_format:Y-m-d'
        ],
        'time' => [
            'required', 

        ],
        'user_id' => [
            'required', 
            'exists:users,id' 
        ],
        'trek_id' => [
            'required', 
            'exists:treks,id'
        ],
        'appDateIni' => [
            'required', 
            'date', 
        ],
        'appDateEnd' => [
            'required', 
            'date', 
            'after_or_equal:appDateIni'
        ],
    ];
}

public function messages(): array
{
    return [
        'day.required' => 'Debes seleccionar un día para la quedada.',
        'day.date' => 'El día debe ser una fecha válida.',
        'day.date_format' => 'El formato de fecha debe ser Año-Mes-Día.',

        'time.required' => 'Debes indicar la hora de la quedada.',

        'user_id.required' => 'Debes seleccionar un monitor.',
        'user_id.exists' => 'El monitor seleccionado no existe en nuestra base de datos.',

        'trek_id.required' => 'Debes seleccionar una ruta.',
        'trek_id.exists' => 'La ruta seleccionada no es válida.',

        'appDateIni.required' => 'Debes indicar la fecha de inicio de inscripción.',
        'appDateIni.date' => 'La fecha de inicio de inscripción no es válida.',

        'appDateEnd.required' => 'Debes indicar la fecha de fin de inscripción.',
        'appDateEnd.date' => 'La fecha de fin de inscripción no es válida.',
        'appDateEnd.after_or_equal' => 'La fecha de finalización no puede ser anterior a la fecha de inicio.',
    ];
}
}
