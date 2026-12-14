<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Stancl\Tenancy\Contracts\TenantCouldNotBeIdentifiedException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'rol' => \App\Http\Middleware\VerificarRol::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // X-Tenant ausente, vacío o de una empresa que no existe
        $exceptions->render(function (TenantCouldNotBeIdentifiedException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'exito'   => false,
                    'message' => 'Empresa no identificada',
                    'data'    => [],
                ], 401);
            }
        });

        // Sin token, o token inválido o vencido
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'exito'   => false,
                    'message' => 'Sesión no válida o expirada',
                    'data'    => [],
                ], 401);
            }
        });
    })->create();
