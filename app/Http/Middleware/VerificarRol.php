<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->user();

        if (! $usuario || ! in_array($usuario->id_rol, array_map('intval', $roles), true)) {
            return response()->json([
                'exito'   => false,
                'message' => 'No tiene permisos para realizar esta acción',
                'data'    => [],
            ], 403);
        }

        return $next($request);
    }
}