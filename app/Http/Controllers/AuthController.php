<?php

namespace App\Http\Controllers;

use App\Http\Requests\Api\LoginRequest;
use App\Models\Empresa;
use App\Models\Tenant;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $datos = $request->validated();

        $empresa = Empresa::where('nit', $datos['nit'])
            ->where('activo', 0)
            ->first();

        $tenant = $empresa ? Tenant::find($empresa->id) : null;

        if (! $tenant) {
            return $this->fallo('Credenciales incorrectas');
        }

        tenancy()->initialize($tenant);

        $usuario = Usuario::where('email', $datos['email'])
            ->where('activo', 0)
            ->first();

        if (! $usuario || ! Hash::check($datos['password'], $usuario->password)) {
            return $this->fallo('Credenciales incorrectas');
        }

        $usuario->update(['ultimo_acceso' => now()]);

        return $this->exito('Inicio de sesión correcto', [
            'token'      => $usuario->createToken('api')->plainTextToken,
            'empresa_id' => $empresa->id,
            'usuario'    => $usuario->load('rol')->toArray(),
        ]);
    }
}