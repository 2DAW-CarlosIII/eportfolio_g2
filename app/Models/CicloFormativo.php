<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CicloFormativo extends Model
{
    protected $table = 'ciclos_formativos';

    protected $fillable = [
        'familia_profesional_id',
        'codigo',
        'nombre',
        'grado',
    ];

    public function familia(): BelongsTo
    {
        return $this->belongsTo(FamiliaProfesional::class, 'familia_profesional_id');
    }

    public function modulos(): HasMany
    {
        return $this->hasMany(ModuloFormativo::class);
    }
}
