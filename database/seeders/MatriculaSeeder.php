<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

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

        $modulos1 = ModuloFormativo::where('codigo', $ciclo->id)->where('curso_escolar', 'PRIMERO')->pluck('id');
        $modulos2 = ModuloFormativo::where('codigo', $ciclo->id)->where('curso_escolar', 'SEGUNDO')->pluck('id');


        //Contar el número de estudiantes en la base de datos para asignarle el curso en el for siguiente
        $estudiantes = User::where('rol', 'estudiante')->count();

        //Asignar los modulos formativos a los estudiantes
        for ($i = 1; $i <= $estudiantes; $i++) {
            $user = User::find($i);
            if ($user) {
                if ($i == 1) {
                    $user->modulosMatriculados()->attach($modulos2);
                } else {
                    $user->modulosMatriculados()->attach($modulos1);
                }
            }
        }

    }
}
