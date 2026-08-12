<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pais;
use App\Models\Departamento;

class DepartamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lista de departamentos organizada por país
        $departamentosPorPais = [
            'Alemania' => ['Baviera', 'Berlín', 'Hamburgo', 'Sajonia', 'Hesse'],
            'Argentina' => ['Buenos Aires', 'Córdoba', 'Santa Fe', 'Mendoza', 'Tucumán'],
            'Australia' => ['Nueva Gales del Sur', 'Victoria', 'Queensland', 'Australia Occidental', 'Tasmania'],
            'Brasil' => ['Sâo Paulo', 'Río de Janeiro', 'Minas Gerais', 'Bahía', 'Paraná'],
            'Canadá' => ['Ontario', 'Quebec', 'Colombia Británica', 'Alberta', 'Manitoba'],
            'Chile' => ['Santiago', 'Valparaíso', 'Biobío', 'Antofagasta', 'Araucanía'],
            'China' => ['Cantón', 'Sichuan', 'Zhejiang', 'Henan', 'Shandong'],
            'Colombia' => ['Cauca', 'Antioquia', 'Valle del Cauca', 'Cundinamarca', 'Atlántico'],
            'España' => ['Madrid', 'Cataluña', 'Andalucía', 'País Vasco', 'Comunidad Valenciana'],
            'Estados Unidos' => ['California', 'Texas', 'Florida', 'Nueva York', 'Illinois'],
            'Francia' => ['Isla de Francia', 'Provenza-Alpes-Costa Azul', 'Occitania', 'Nueva Aquitania', 'Auvernia-Ródano-Alpes'],
            'India' => ['Maharastra', 'Uttar Pradesh', 'Tamil Nadu', 'Bengala Occidental', 'Karnataka'],
            'Italia' => ['Lombardía', 'Lacio', 'Campania', 'Véneto', 'Piamonte'],
            'Japón' => ['Tokio', 'Osaka', 'Kanagawa', 'Aichi', 'Hokkaido'],
            'México' => ['Ciudad de México', 'Jalisco', 'Nuevo León', 'Puebla', 'Veracruz'],
            'Perú' => ['Lima', 'Arequipa', 'Cuzco', 'La Libertad', 'Piura'],
            'Reino Unido' => ['Inglaterra', 'Escocia', 'Gales', 'Irlanda del Norte', 'Gran Londres'],
        ];

        // Recorremos los países y creamos sus departamentos
        foreach ($departamentosPorPais as $nombrePais => $departamentos) {
            $pais = Pais::where('nombre', $nombrePais)->first();

            if ($pais) {
                foreach ($departamentos as $nombreDepto) {
                    Departamento::create([
                        'nombre' => $nombreDepto,
                        'pais_id' => $pais->id,
                    ]);
                }
            }
        }
    }
}
