<?php

namespace App\Http\Requests\Api\Cliente;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class GrupoTrabajoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $crear = $this->is('api/grupos-trabajo/crear');

        return [
            'id' => $crear
                ? ['exclude']
                : ['required', 'integer', 'exists:grupos_trabajos,id'],
            'grupo' => [
                'required',
                'string',
                'max:100',
                Rule::unique('grupos_trabajos', 'grupo')
                    ->ignore($crear ? null : $this->input('id')),
            ],
            'activo' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'    => 'No se recibió el grupo a modificar.',
            'id.integer'     => 'El identificador del grupo no es válido.',
            'id.exists'      => 'El grupo de trabajo no existe.',
            'grupo.required' => 'El nombre del grupo es obligatorio.',
            'grupo.string'   => 'El nombre del grupo debe ser texto.',
            'grupo.max'      => 'El nombre del grupo no puede superar 100 caracteres.',
            'grupo.unique'   => 'Ya existe un grupo con ese nombre.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'message' => $validator->errors()->first(),
            'data'    => [],
            'exito'   => false,
        ]));
    }
}