<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ModuloFormativo extends Model
{
    protected $table = 'modulos_formativos';

     protected $fillable = [
        'ciclo_formativo_id',
        'codigo',
        'nombre',
        'horas_totales',
        'curso_escolar',
    ];

    public function estudiantes(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'matriculas',
            'modulo_formativo_id',
            'estudiante_id'
        )->withTimestamps();
    }
}
