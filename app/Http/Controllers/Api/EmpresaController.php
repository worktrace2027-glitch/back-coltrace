<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CrearEmpresaRequest;
use App\Models\Empresa;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmpresaController extends Controller
{
    public function consultar(Request $request)
    {
        $consulta = Empresa::query();

        if ($request->filled('nit')) {
            $consulta->where('nit', $request->nit);
        }

        if ($request->filled('activo')) {
            $consulta->where('activo', $request->boolean('activo'));
        }

        $empresas = $consulta->orderBy('razon_social')->get();

        return $this->exito(
            $empresas->isEmpty() ? 'No se encontraron empresas' : 'Consulta realizada correctamente',
            $empresas->toArray()
        );
    }

    public function crear(CrearEmpresaRequest $request)
    {
        $datos = $request->validated();

        if (Empresa::where('nit', $datos['nit'])->exists()) {
            return $this->fallo('Ya existe una empresa con ese NIT');
        }

        $empresa = Empresa::create([
            'nit'            => $request->nit,
            'cod_pais'       => $request->cod_pais,
            'razon_social'   => $request->razon_social,
            'email_contacto' => $request->email_contacto,
            'telefono'       => $request->telefono,
            'activo'         => true,
        ]);

       /*  try {
            Tenant::create(['id' => $empresa->id]); // crea la base coltrace{id}
        } catch (\Throwable $e) {
            report($e);
            $empresa->delete();

            return $this->fallo('No se pudo crear la base de datos de la empresa');
        } */

        return $this->exito('Empresa creada correctamente', $empresa->toArray());
    }
}
