<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Empresa;
use App\Models\Egresado;


class EmpresaegresadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $egresados=Egresado::all();
        $empresas=Empresa::pluck('id');
        foreach($egresados as $egresado)
            {
                $idalazar=Empresa::inRandomOrder()->take(rand(1,2))->pluck('id');
                $egresado->empresas()->sync($idalazar);
            }
    }
}
