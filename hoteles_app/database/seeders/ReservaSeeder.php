<?php

namespace Database\Seeders;

use App\Models\Agencia;
use App\Models\Habitacion;
use App\Models\Particular;
use App\Models\Reserva;
use Illuminate\Database\Seeder;

class ReservaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reservas = [
            ['codigo_habitacion' => 'HAB-101', 'agencia' => 'AG-1', 'particular' => null],
            ['codigo_habitacion' => 'HAB-102', 'agencia' => 'AG-1', 'particular' => null],
            ['codigo_habitacion' => 'HAB-201', 'agencia' => 'AG-2', 'particular' => null],
            ['codigo_habitacion' => 'HAB-301', 'agencia' => null, 'particular' => 'PART-1'],
            ['codigo_habitacion' => 'HAB-302', 'agencia' => null, 'particular' => 'PART-2'],
            ['codigo_habitacion' => 'HAB-401', 'agencia' => null, 'particular' => 'PART-3'],
            ['codigo_habitacion' => 'HAB-501', 'agencia' => 'AG-2', 'particular' => null],
            ['codigo_habitacion' => 'HAB-502', 'agencia' => null, 'particular' => 'PART-1'],
        ];

        $fechas = [
            ['2026-09-01', '2026-09-05'],
            ['2026-09-10', '2026-09-15'],
            ['2026-09-20', '2026-09-22'],
            ['2026-10-01', '2026-10-07'],
            ['2026-10-05', '2026-10-10'],
            ['2026-10-15', '2026-10-20'],
            ['2026-10-21', '2026-10-25'],
            ['2026-11-01', '2026-11-08'],
        ];

        foreach ($reservas as $indice => $reserva) {
            $habitacion = Habitacion::where('codigo', $reserva['codigo_habitacion'])->first();

            if ($habitacion) {
                $agenciaId = null;
                if ($reserva['agencia']) {
                    $agencia = Agencia::where('codigo', $reserva['agencia'])->first();
                    $agenciaId = $agencia ? $agencia->id : null;
                }

                $particularId = null;
                if ($reserva['particular']) {
                    $particular = Particular::where('codigo', $reserva['particular'])->first();
                    $particularId = $particular ? $particular->id : null;
                }

                Reserva::create([
                    'fecha_ini' => $fechas[$indice][0],
                    'fecha_fin' => $fechas[$indice][1],
                    'habitacion_id' => $habitacion->id,
                    'agencia_id' => $agenciaId,
                    'particular_id' => $particularId,
                ]);
            }
        }
    }
}
