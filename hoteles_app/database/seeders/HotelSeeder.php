<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Hotel;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hoteles = [
            'CAT-1' => [
                ['nombre' => 'Hotel Central', 'direccion' => 'Calle Mayor 10', 'tfno' => '911111111', 'ano_construccion' => 1980],
                ['nombre' => 'Hotel Sol', 'direccion' => 'Avda. del Mar 5', 'tfno' => '911111112', 'ano_construccion' => 1995],
            ],
            'CAT-2' => [
                ['nombre' => 'Hotel Marina', 'direccion' => 'Paseo Marítimo 20', 'tfno' => '911111113', 'ano_construccion' => 2005],
                ['nombre' => 'Hotel Sierra', 'direccion' => 'Camino del Monte 3', 'tfno' => '911111114', 'ano_construccion' => 2010],
            ],
            'CAT-3' => [
                ['nombre' => 'Gran Hotel Palace', 'direccion' => 'Plaza Real 1', 'tfno' => '911111115', 'ano_construccion' => 2018],
            ],
        ];

        foreach ($hoteles as $codigoCategoria => $hotelesDeCategoria) {
            $categoria = Categoria::where('codigo', $codigoCategoria)->first();

            if ($categoria) {
                foreach ($hotelesDeCategoria as $hotel) {
                    Hotel::create([
                        'nombre' => $hotel['nombre'],
                        'direccion' => $hotel['direccion'],
                        'tfno' => $hotel['tfno'],
                        'ano_construccion' => $hotel['ano_construccion'],
                        'categoria_id' => $categoria->id,
                    ]);
                }
            }
        }
    }
}
