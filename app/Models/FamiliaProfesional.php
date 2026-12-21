<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FamiliaProfesional extends Model
{
    protected $table = 'familias_profesionales';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
    ];

    public function ciclos(): HasMany
    {
        return $this->hasMany(CicloFormativo::class);
    }
}
