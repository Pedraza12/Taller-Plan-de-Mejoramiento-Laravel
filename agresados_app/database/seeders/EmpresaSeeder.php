<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Empresa;

class EmpresaSeeder extends Seeder
{
    public function run(): void
    {

        $nombres = [
            'Ecopetrol',
            'Bancolombia',
            'Nutresa',
            'EPM (Empresas Públicas de Medellín)',
            'Grupo Argos',
        ];


        foreach ($nombres as $nombre) {
            Empresa::create([
                'nombreempresa' => $nombre
            ]);
        }
    }
}
