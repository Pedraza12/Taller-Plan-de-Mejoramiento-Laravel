<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            ['codigo' => 'CAT-1', 'iva' => 10.00, 'descripcion' => 'Categoría económica'],
            ['codigo' => 'CAT-2', 'iva' => 21.00, 'descripcion' => 'Categoría estándar'],
            ['codigo' => 'CAT-3', 'iva' => 21.00, 'descripcion' => 'Categoría de lujo'],
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}
