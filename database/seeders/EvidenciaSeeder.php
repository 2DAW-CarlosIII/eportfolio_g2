<?php

namespace Database\Seeders;

use App\Models\Evidencia;
use Illuminate\Database\Seeder;

class EvidenciaSeeder extends Seeder
{
    public function run(): void
    {
        $evidencias = [
            ['estudiante_id' => 1, 'tarea_id' => 1, 'url' => 'https://example.com', 'descripcion' => 'Instalación de Laravel y desarrollo colaborativo con GitHub', 'estado_validacion' => 'validada'],
            ['estudiante_id' => 1, 'tarea_id' => 2, 'url' => 'https://example.com', 'descripcion' => 'Configuración del proyecto y comando propio de Artisan', 'estado_validacion' => 'validada'],
            ['estudiante_id' => 1, 'tarea_id' => 3, 'url' => 'https://example.com', 'descripcion' => 'Rutas con nombre, grupos y restricciones', 'estado_validacion' => 'pendiente'],
            ['estudiante_id' => 2, 'tarea_id' => 1, 'url' => 'https://example.com', 'descripcion' => 'Instalación de Laravel en el ePortfolio del grupo', 'estado_validacion' => 'validada'],
            ['estudiante_id' => 2, 'tarea_id' => 2, 'url' => 'https://example.com', 'descripcion' => 'Fichero de configuración propio', 'estado_validacion' => 'rechazada'],
            ['estudiante_id' => 3, 'tarea_id' => 1, 'url' => 'https://example.com', 'descripcion' => 'Pull request revisado por un compañero', 'estado_validacion' => 'asignada'],
            ['estudiante_id' => 3, 'tarea_id' => 3, 'url' => 'https://example.com', 'descripcion' => 'Respuesta en JSON con la configuración', 'estado_validacion' => 'pendiente'],
            ['estudiante_id' => 4, 'tarea_id' => 2, 'url' => 'https://example.com', 'descripcion' => 'Layout con la plantilla del grupo', 'estado_validacion' => 'validada'],
        ];

        foreach ($evidencias as $evidencia) {
            Evidencia::create($evidencia);
        }
    }
}
