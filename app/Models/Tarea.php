<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected function casts(): array
    {
        return [
            'fecha_apertura' => 'datetime',
            'fecha_cierre' => 'datetime',
            'activo' => 'boolean',
        ];
    }

    protected $fillable = ['fecha_apertura', 'fecha_cierre', 'activo','observaciones',];
}
