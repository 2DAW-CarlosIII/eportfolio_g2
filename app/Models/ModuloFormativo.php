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

    public function ciclo()
    {
        return $this->belongsTo(CicloFormativo::class, 'ciclo_formativo_id');
    }

    public function docente()
    {
        return $this->belongsTo(User::class, 'docente_id');
    }

    public function estudiantes()
    {
        return $this->belongsToMany(User::class, 'matriculas', 'modulo_formativo_id', 'estudiante_id');
    }
}