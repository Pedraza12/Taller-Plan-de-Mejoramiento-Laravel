<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Areaconocimiento;

class AreaconocimientoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Áreas de conocimiento estándar
        $areas = [
            ['nombrearea' => 'Ingeniería, Arquitectura, Urbanismo y afines'],
            ['nombrearea' => 'Economía, Administración, Contaduría y afines'],
            ['nombrearea' => 'Ciencias de la Salud'],
            ['nombrearea' => 'Ciencias Sociales y Humanas'],
            ['nombrearea' => 'Matemáticas y Ciencias Naturales'],
        ];

        foreach ($areas as $area) {
            Areaconocimiento::create($area);
        }
    }
}