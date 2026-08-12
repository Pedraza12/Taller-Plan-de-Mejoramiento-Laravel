<?php

namespace Database\Seeders;

use App\Models\Agencia;
use Illuminate\Database\Seeder;

class AgenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agencias = [
            ['codigo' => 'AG-1', 'nombre' => 'Viajes Global', 'tfno' => '922222221', 'direccion' => 'Calle Turismo 1', 'nombre_persona' => 'Pedro López'],
            ['codigo' => 'AG-2', 'nombre' => 'Mundo Travel', 'tfno' => '922222222', 'direccion' => 'Avda. Vacaciones 2', 'nombre_persona' => 'Laura Martín'],
        ];

        foreach ($agencias as $agencia) {
            Agencia::create($agencia);
        }
    }
}
