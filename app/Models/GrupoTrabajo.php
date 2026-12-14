<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class GrupoTrabajo extends Model
{
    protected $table = 'grupos_trabajos';

    protected $fillable = ['grupo', 'activo', 'id_usuario'];

    protected $attributes = ['activo' => false]; // habilitado

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    // Usuario que creó el grupo
    public function creador(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    // Usuarios que pertenecen al grupo
    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(Usuario::class, 'grupo_trabajo_usuario', 'id_grupo_trabajo', 'id_usuario')
                    ->withTimestamps();
    }
}