<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pais;

class PaisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pais::create(['nombre' => 'Alemania']);
        Pais::create(['nombre' => 'Argentina']);
        Pais::create(['nombre' => 'Australia']);
        Pais::create(['nombre' => 'Brasil']);
        Pais::create(['nombre' => 'Canadá']);
        Pais::create(['nombre' => 'Chile']);
        Pais::create(['nombre' => 'China']);
        Pais::create(['nombre' => 'Colombia']);
        Pais::create(['nombre' => 'España']);
        Pais::create(['nombre' => 'Estados Unidos']);
        Pais::create(['nombre' => 'Francia']);
        Pais::create(['nombre' => 'India']);
        Pais::create(['nombre' => 'Italia']);
        Pais::create(['nombre' => 'Japón']);
        Pais::create(['nombre' => 'México']);
        Pais::create(['nombre' => 'Perú']);
        Pais::create(['nombre' => 'Reino Unido']);
    }
}
