<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ValidarCredencialesRequest extends FormRequest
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
            'empresa_id' => ['required', 'integer'],
            'email'      => ['required', 'email'],
            'password'   => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'empresa_id.required' => 'La empresa es obligatoria.',
            'empresa_id.integer'  => 'La empresa no es válida.',

            'email.required'      => 'El correo es obligatorio.',
            'email.email'         => 'El correo no tiene un formato válido.',

            'password.required'   => 'La contraseña es obligatoria.',
            'password.string'     => 'La contraseña debe ser texto.',
        ];
    }
}
