<?php

namespace Database\Seeders;

use App\Models\CicloFormativo;
use App\Models\ModuloFormativo;
use App\Models\User;
use Illuminate\Database\Seeder;

class MatriculaSeeder extends Seeder
{

    public function run(): void
    {
        $cicloDaw = CicloFormativo::where('codigo', 'DAPW3')->first();

        if (!$cicloDaw) {
            return;
        }

        $modulosSegundo = ModuloFormativo::where('ciclo_formativo_id', $cicloDaw->id)
            ->where('curso_escolar', 'SEGUNDO')
            ->pluck('id');

        $modulosPrimero = ModuloFormativo::where('ciclo_formativo_id', $cicloDaw->id)
            ->where('curso_escolar', 'PRIMERO')
            ->pluck('id');

       
        $ana = User::find(1);
        if ($ana) {
            $ana->modulosMatriculados()->attach($modulosSegundo);
        }

       
        $otrosUsuarios = User::where('id', '!=', 1)->get();
        foreach ($otrosUsuarios as $usuario) {
            $usuario->modulosMatriculados()->attach($modulosPrimero);
        }
    }
}
