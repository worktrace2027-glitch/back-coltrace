<?php


use App\Http\Controllers\Api\Cliente\GrupoTrabajoController;
use App\Http\Controllers\Api\Cliente\UsuarioController;
use App\Http\Controllers\Api\EmpresaController;

use App\Http\Controllers\Api\RolController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByRequestData;

// ───── Públicas ─────
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    /* Route::get('consultar', [EmpresaController::class, 'consultar']); */
    /* Route::get('consultar', [RolController::class, 'consultar']); */
});

// ───── Protegidas (cabeceras X-Tenant + Authorization) ─────
Route::middleware([InitializeTenancyByRequestData::class, 'auth:sanctum'])->group(function () {

    // Solo personal de ColTrace (rol 1)
    Route::middleware('rol:1')->prefix('empresas')->group(function () {
        Route::get('consultar', [EmpresaController::class, 'consultar']);
        Route::post('crear', [EmpresaController::class, 'crear']);
    });

    Route::prefix('usuarios')->group(function () {
        Route::get('consultar', [UsuarioController::class, 'consultar']);
        Route::post('crear', [UsuarioController::class, 'crear']);
    });

    Route::prefix('grupos-trabajo')->group(function () {
        Route::get('consultar', [GrupoTrabajoController::class, 'consultar']);
        Route::post('crear', [GrupoTrabajoController::class, 'crear']);
        Route::post('editar', [GrupoTrabajoController::class, 'editar']);
        Route::post('estado', [GrupoTrabajoController::class, 'estado']);


    });
});