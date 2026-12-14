<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'id_rol',
        'activo',
        'ultimo_acceso',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'ultimo_acceso' => 'datetime',
            'activo' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'id_rol');
    }

    // Grupos a los que pertenece
    public function gruposTrabajo(): BelongsToMany
    {
        return $this->belongsToMany(GrupoTrabajo::class, 'grupo_trabajo_usuario', 'id_usuario', 'id_grupo_trabajo')
                    ->withTimestamps();
    }

    // Grupos que él creó
    public function gruposCreados(): HasMany
    {
        return $this->hasMany(GrupoTrabajo::class, 'id_usuario');
    }
}