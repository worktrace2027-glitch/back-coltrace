<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CrearEmpresaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nit'            => ['required', 'string', 'max:20'],
            'codigo_pais'    => ['required', 'string', 'max:20'],
            'razon_social'   => ['required', 'string', 'max:255'],
            'email_contacto' => ['nullable', 'email', 'max:255'],
            'telefono'       => ['nullable', 'string', 'max:30'],
        ];
    }

    public function messages(): array
    {
        return [
            'nit.required'  => 'El NIT es obligatorio.',
            'nit.string'    => 'El NIT debe ser texto.',
            'nit.max'       => 'El NIT no puede superar los 20 caracteres.',

            'razon_social.required'   => 'La razón social es obligatoria.',
            'razon_social.string'     => 'La razón social debe ser texto.',
            'razon_social.max'        => 'La razón social no puede superar los 255 caracteres.',

            'email_contacto.email'    => 'El correo de contacto no tiene un formato válido.',
            'email_contacto.max'      => 'El correo de contacto no puede superar los 255 caracteres.',

            'telefono.string'         => 'El teléfono debe ser texto.',
            'telefono.max'            => 'El teléfono no puede superar los 30 caracteres.',
        ];
    }
}
