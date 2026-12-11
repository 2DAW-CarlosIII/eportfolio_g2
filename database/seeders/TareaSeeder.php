<?php

namespace Database\Seeders;

use App\Models\Tarea;
use Illuminate\Database\Seeder;

class TareaSeeder extends Seeder
{
    public function run(): void
    {
        $tareas = [
            [
                'fecha_apertura' => '2026-11-02 08:00:00',
                'fecha_cierre' => '2026-11-09 23:59:00',
                'activo' => false,
                'observaciones' => 'Instalación de Laravel y desarrollo colaborativo',
            ],
            [
                'fecha_apertura' => '2026-11-05 08:00:00',
                'fecha_cierre' => '2026-11-12 23:59:00',
                'activo' => false,
                'observaciones' => 'Configuración del proyecto',
            ],
            [
                'fecha_apertura' => '2026-11-09 08:00:00',
                'fecha_cierre' => '2026-11-16 23:59:00',
                'activo' => true,
                'observaciones' => 'Rutas',
            ],
        ];

        foreach ($tareas as $tarea) {
            Tarea::create($tarea);
        }
    }
}
