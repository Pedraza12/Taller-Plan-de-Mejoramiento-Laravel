<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clientes = [
            ['nif' => '11111111A', 'nombre' => 'Ana García', 'direccion' => 'Calle Mayor 1', 'ciudad' => 'Madrid', 'tfno' => '600111222'],
            ['nif' => '22222222B', 'nombre' => 'Luis Fernández', 'direccion' => 'Avda. Sol 23', 'ciudad' => 'Barcelona', 'tfno' => '600333444'],
            ['nif' => '33333333C', 'nombre' => 'Carmen Ruiz', 'direccion' => 'Plaza Nueva 5', 'ciudad' => 'Sevilla', 'tfno' => '600555666'],
        ];

        foreach ($clientes as $cliente) {
            Cliente::create($cliente);
        }
    }
}
