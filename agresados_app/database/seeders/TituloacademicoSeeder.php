<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tituloacademico;

class TituloacademicoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Títulos profesionales comunes
        $titulos = [
            'Ingeniero de Sistemas',
            'Administrador de Empresas',
            'Contador Público',
            'Abogado',
            'Diseñador Gráfico',
            'Psicólogo',
            'Licenciado en Educación',
        ];

        foreach ($titulos as $titulo) {
            Tituloacademico::create([
                'nombretitulo' => $titulo,
            ]);
        }
    }
}