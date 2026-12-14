<?php

namespace App\Http\Requests\Api;

class LoginRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'nit'      => ['required', 'string', 'max:20'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nit.required'      => 'El NIT es obligatorio.',
            'nit.string'        => 'El NIT debe ser texto.',
            'nit.max'           => 'El NIT no puede superar los 20 caracteres.',

            'email.required'    => 'El correo es obligatorio.',
            'email.email'       => 'El correo no tiene un formato válido.',

            'password.required' => 'La contraseña es obligatoria.',
            'password.string'   => 'La contraseña debe ser texto.',
        ];
    }
}