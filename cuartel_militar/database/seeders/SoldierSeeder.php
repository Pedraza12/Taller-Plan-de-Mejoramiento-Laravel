<?php

namespace Database\Seeders;

use App\Models\ArmyCorp;
use App\Models\Company;
use App\Models\Quarter;
use App\Models\Service;
use App\Models\Soldier;
use Illuminate\Database\Seeder;

class SoldierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $soldiers = [
            ['nombre' => 'Carlos', 'apellido' => 'Ramírez', 'grado' => 'Cabo', 'armyCorp' => 'Infantería', 'quarter' => 'Cuartel Central', 'company' => 'Compañía de asalto', 'services' => ['Patrulla nocturna', 'Entrenamiento táctico']],
            ['nombre' => 'Miguel', 'apellido' => 'Torres', 'grado' => 'Sargento', 'armyCorp' => 'Caballería', 'quarter' => 'Cuartel Norte', 'company' => 'Compañía de transporte', 'services' => ['Mantenimiento de vehículos']],
            ['nombre' => 'Andrés', 'apellido' => 'Molina', 'grado' => 'Soldado', 'armyCorp' => 'Artillería', 'quarter' => 'Cuartel Sur', 'company' => 'Compañía de apoyo', 'services' => ['Guardia en cuartel', 'Apoyo logístico']],
            ['nombre' => 'Raúl', 'apellido' => 'Vega', 'grado' => 'Capitán', 'armyCorp' => 'Ingenieros', 'quarter' => 'Cuartel Central', 'company' => 'Compañía de comunicaciones', 'services' => ['Apoyo logístico']],
            ['nombre' => 'Jorge', 'apellido' => 'Navarro', 'grado' => 'Soldado', 'armyCorp' => 'Infantería', 'quarter' => 'Cuartel Norte', 'company' => 'Compañía de asalto', 'services' => ['Patrulla nocturna', 'Guardia en cuartel', 'Entrenamiento táctico']],
        ];

        foreach ($soldiers as $soldier) {
            $armyCorp = ArmyCorp::where('denominacion', $soldier['armyCorp'])->first();
            $quarter = Quarter::where('nombre', $soldier['quarter'])->first();
            $company = Company::where('actividad', $soldier['company'])->first();

            if ($armyCorp && $quarter && $company) {
                $soldierModel = Soldier::create([
                    'nombre' => $soldier['nombre'],
                    'apellido' => $soldier['apellido'],
                    'grado' => $soldier['grado'],
                    'armyCorp_id' => $armyCorp->id,
                    'quarter_id' => $quarter->id,
                    'company_id' => $company->id,
                ]);

                $serviceIds = Service::whereIn('actividad_servicio', $soldier['services'])->pluck('id');
                $soldierModel->services()->attach($serviceIds);
            }
        }
    }
}
