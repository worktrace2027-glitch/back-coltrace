<?php

namespace App\Http\Traits;

use Illuminate\Http\JsonResponse;

trait RespuestaApi
{
    protected function exito(string $message, array $data = [], int $status = 200): JsonResponse
    {
        return response()->json([
            'exito'   => true,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }

    protected function fallo(string $message, array $data = [], int $status = 200): JsonResponse
    {
        return response()->json([
            'exito'   => false,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }
}