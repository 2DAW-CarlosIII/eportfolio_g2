<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ModuloFormativo;
use App\Models\CicloFormativo;

class MatriculaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Buscar los modulos formativos del ciclo formativo que tiene el código 'DAPW3'
        //aqui se pdoría usar un méeetodo del modelo de ciclo formativo para obtener los modulos formativos de ese ciclo formativo
        $ciclo = CicloFormativo::where('codigo', 'DAPW3')->first();

        $modulos1 = ModuloFormativo::where('ciclo_formativo_id', $ciclo->id)->where('curso_escolar', 'PRIMERO')->pluck('id');
        $modulos2 = ModuloFormativo::where('ciclo_formativo_id', $ciclo->id)->where('curso_escolar', 'SEGUNDO')->pluck('id');


        $user = User::find(1)->modulosMatriculados()->attach($modulos2);
        $user = User::find(2)->modulosMatriculados()->attach($modulos1);
        $user = User::find(3)->modulosMatriculados()->attach($modulos1);
        $user = User::find(4)->modulosMatriculados()->attach($modulos1);

    }
}
