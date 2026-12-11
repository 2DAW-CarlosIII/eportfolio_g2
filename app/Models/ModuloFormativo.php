<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
