<?php

namespace Database\Seeders;

use App\Models\Coche;
use App\Models\Revision;
use Illuminate\Database\Seeder;

class RevisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $revisionesPorMatricula = [
            '1234ABC' => [
                ['codigo' => 'REV-001', 'filtro' => true, 'aceite' => true, 'frenos' => false],
                ['codigo' => 'REV-002', 'filtro' => false, 'aceite' => false, 'frenos' => true],
            ],
            '5678DEF' => [
                ['codigo' => 'REV-003', 'filtro' => true, 'aceite' => false, 'frenos' => true],
            ],
            '9012GHI' => [
                ['codigo' => 'REV-004', 'filtro' => false, 'aceite' => true, 'frenos' => false],
                ['codigo' => 'REV-005', 'filtro' => true, 'aceite' => true, 'frenos' => true],
            ],
            '3456JKL' => [
                ['codigo' => 'REV-006', 'filtro' => true, 'aceite' => true, 'frenos' => true],
            ],
            '7890MNO' => [
                ['codigo' => 'REV-007', 'filtro' => false, 'aceite' => false, 'frenos' => true],
            ],
        ];

        foreach ($revisionesPorMatricula as $matricula => $revisiones) {
            $coche = Coche::where('matricula', $matricula)->first();

            if ($coche) {
                foreach ($revisiones as $revision) {
                    Revision::create([
                        'codigo' => $revision['codigo'],
                        'filtro' => $revision['filtro'],
                        'aceite' => $revision['aceite'],
                        'frenos' => $revision['frenos'],
                        'coche_id' => $coche->id,
                    ]);
                }
            }
        }
    }
}
