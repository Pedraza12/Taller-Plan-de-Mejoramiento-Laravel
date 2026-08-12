<?php

namespace Database\Seeders;

use App\Models\Particular;
use Illuminate\Database\Seeder;

class ParticularSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $particulares = [
            ['codigo' => 'PART-1', 'nombre' => 'Sara Gómez', 'direccion' => 'Calle Casa 4', 'tfno' => '633333331'],
            ['codigo' => 'PART-2', 'nombre' => 'Javier Díaz', 'direccion' => 'Avda. Hogar 7', 'tfno' => '633333332'],
            ['codigo' => 'PART-3', 'nombre' => 'Marta Sánchez', 'direccion' => 'Plaza Familiar 2', 'tfno' => '633333333'],
        ];

        foreach ($particulares as $particular) {
            Particular::create($particular);
        }
    }
}
