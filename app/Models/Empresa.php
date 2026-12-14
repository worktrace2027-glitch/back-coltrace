<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

class Empresa extends Model
{
    use CentralConnection;

    protected $table = 'empresas';

    protected $fillable = [
        'nit',
        'razon_social',
        'email_contacto',
        'telefono',
        'codigo_pais',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }
}
