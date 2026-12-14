<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use Illuminate\Http\Request;

class RolController extends Controller
{
    public function consultar(Request $request)
    {
        $consulta = Rol::query()->orderBy('rol')->get();

        return $this->exito(
            $consulta->isEmpty() ? 'No se encontraron empresas' : 'Consulta realizada correctamente',
            $consulta->toArray()
        );
    }
}
