<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tituloacademico;
use App\Models\Egresado;


class TituloacademicoegresadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $egresados=Egresado::all();
        $tituloacademico=Tituloacademico::pluck('id');
            foreach ($egresados as $egresado) {
                $titulosAzar = Tituloacademico::inRandomOrder()->take(rand(1, 2))->pluck('id');
                $egresado->tituloacademicos()->sync($titulosAzar);
}
    }
}
