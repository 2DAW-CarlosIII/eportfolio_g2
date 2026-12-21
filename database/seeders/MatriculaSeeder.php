<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CicloFormativo;
use App\Models\ModuloFormativo;
use App\Models\User;


class MatriculaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ciclo = CicloFormativo::where('codigo', 'DAPW3')->first();

        $modulosPrimero = ModuloFormativo::where('ciclo_formativo_id', $ciclo->id)->where('curso_escolar', 'PRIMERO')->pluck('id');
        $modulosSegundo = ModuloFormativo::where('ciclo_formativo_id', $ciclo->id)->where('curso_escolar', 'SEGUNDO')->pluck('id');

        User::find(1)->modulosMatriculados()->attach($modulosSegundo);
        User::where('id', '>', 1)->get()->each(function ($user) use ($modulosPrimero) {
            $user->modulosMatriculados()->attach($modulosPrimero);
        });
    }
}
