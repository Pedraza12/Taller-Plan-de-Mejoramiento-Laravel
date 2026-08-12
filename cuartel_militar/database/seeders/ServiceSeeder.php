<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['actividad_servicio' => 'Patrulla nocturna'],
            ['actividad_servicio' => 'Guardia en cuartel'],
            ['actividad_servicio' => 'Mantenimiento de vehículos'],
            ['actividad_servicio' => 'Entrenamiento táctico'],
            ['actividad_servicio' => 'Apoyo logístico'],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
