<?php

namespace Database\Seeders;

use App\Models\Quarter;
use Illuminate\Database\Seeder;

class QuarterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $quarters = [
            ['nombre' => 'Cuartel Central', 'ubicacion' => 'Madrid'],
            ['nombre' => 'Cuartel Norte', 'ubicacion' => 'Burgos'],
            ['nombre' => 'Cuartel Sur', 'ubicacion' => 'Sevilla'],
        ];

        foreach ($quarters as $quarter) {
            Quarter::create($quarter);
        }
    }
}
