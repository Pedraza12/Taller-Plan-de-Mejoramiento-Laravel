<?php

namespace Database\Seeders;

use App\Models\ArmyCorp;
use Illuminate\Database\Seeder;

class ArmyCorpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $armyCorps = [
            ['denominacion' => 'Infantería'],
            ['denominacion' => 'Caballería'],
            ['denominacion' => 'Artillería'],
            ['denominacion' => 'Ingenieros'],
        ];

        foreach ($armyCorps as $armyCorp) {
            ArmyCorp::create($armyCorp);
        }
    }
}
