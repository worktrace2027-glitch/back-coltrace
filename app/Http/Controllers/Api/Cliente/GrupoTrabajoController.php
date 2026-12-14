<?php

namespace App\Http\Controllers\Api\Cliente;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Cliente\GrupoTrabajoRequest;
use App\Http\Traits\RespuestaApi;
use App\Models\GrupoTrabajo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GrupoTrabajoController extends Controller
{
    use RespuestaApi;

    public function consultar(): JsonResponse
    {
        return response()->json([
            'message' => 'Consulta realizada.',
            'data'    => GrupoTrabajo::orderBy('grupo')->get(),
            'exito'   => true,
        ]);
    }

    public function crear(GrupoTrabajoRequest $request): JsonResponse
    {
        $datos = $request->validated();
        $grupo = GrupoTrabajo::create([
            'grupo'      => $request->validated('grupo'),
            'activo'     => false,
            'id_usuario' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Grupo creado correctamente.',
            'data'    => [$grupo],
            'exito'   => true,
        ]);
    }

    public function editar(GrupoTrabajoRequest $request)
    {
        $grupo = GrupoTrabajo::find($request->id);

        $grupo->grupo = $request->grupo;
        $grupo->save();

        if($grupo){
            return $this->exito("El registro fue editado con éxito.",  [$grupo->toArray()]);
        } else{
            return $this->fallo("No se encontró el registro en el sistema.", []);
        }
       
    } 

    public function estado(Request $request)
    {
        $grupo = GrupoTrabajo::find($request->id);
        if(!$grupo){
            return $this->fallo("No se encontró el registro en el sistema.", []);
        } else { 
            $grupo->activo = !$request->grupo;
            $grupo->save();
            return $this->exito("El registro fue editado con éxito.",  [$grupo->toArray()]);
        }
       
    } 
}
