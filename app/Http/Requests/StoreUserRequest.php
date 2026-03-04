<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['required','string','min:3','max:255'],
            'lastname' => ['nullable','string','min:3','max:255'],
            'dni'      => ['required','string','max:20','unique:users,dni'],
            'email'    => ['required','email','max:255','unique:users,email'],
            'phone'    => ['nullable','string','max:20'],
            'role_id'  => ['required','exists:roles,id'],
            'status'   => ['required', Rule::in(['yes','no'])],
            'password' => ['required','string','min:8','confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'El nombre es obligatorio.',
            'name.string'        => 'El nombre debe ser un texto válido.',
            'name.min'           => 'El nombre debe tener al menos 3 caracteres.',
            'name.max'           => 'El nombre no puede superar los 255 caracteres.',

            'lastname.string'    => 'El apellido debe ser un texto válido.',
            'lastname.min'       => 'El apellido debe tener al menos 3 caracteres.',
            'lastname.max'       => 'El apellido no puede superar los 255 caracteres.',

            'dni.required'       => 'El DNI es obligatorio.',
            'dni.string'         => 'El DNI debe ser un texto válido.',
            'dni.max'            => 'El DNI no puede superar los 20 caracteres.',
            'dni.unique'         => 'Este DNI ya pertenece a otro registro.',

            'email.required'     => 'El correo electrónico es obligatorio.',
            'email.email'        => 'El correo electrónico debe ser válido.',
            'email.max'          => 'El correo electrónico no puede superar los 255 caracteres.',
            'email.unique'       => 'Este correo electrónico ya está registrado por otro usuario.',

            'phone.string'       => 'El teléfono debe ser un texto válido.',
            'phone.max'          => 'El teléfono no puede superar los 20 caracteres.',

            'role_id.required'   => 'El rol es obligatorio.',
            'role_id.exists'     => 'El rol seleccionado no existe.',

            'status.required'    => 'El estado es obligatorio.',
            'status.in'          => 'El estado debe ser "yes" o "no".',

            'password.required'  => 'La contraseña es obligatoria.',
            'password.string'    => 'La contraseña debe ser un texto válido.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
        ];
    }
}