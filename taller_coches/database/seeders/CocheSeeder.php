<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Coche;
use Illuminate\Database\Seeder;

class CocheSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cochesPorCliente = [
            'Ana García' => [
                ['matricula' => '1234ABC', 'marca' => 'Seat', 'modelo' => 'Ibiza', 'color' => 'Rojo', 'precio' => 12500.50],
                ['matricula' => '5678DEF', 'marca' => 'Renault', 'modelo' => 'Clio', 'color' => 'Azul', 'precio' => 11000.00],
            ],
            'Luis Fernández' => [
                ['matricula' => '9012GHI', 'marca' => 'Ford', 'modelo' => 'Focus', 'color' => 'Negro', 'precio' => 14500.75],
            ],
            'Carmen Ruiz' => [
                ['matricula' => '3456JKL', 'marca' => 'Toyota', 'modelo' => 'Corolla', 'color' => 'Blanco', 'precio' => 19000.00],
                ['matricula' => '7890MNO', 'marca' => 'Volkswagen', 'modelo' => 'Golf', 'color' => 'Gris', 'precio' => 17500.25],
            ],
        ];

        foreach ($cochesPorCliente as $nombreCliente => $coches) {
            $cliente = Cliente::where('nombre', $nombreCliente)->first();

            if ($cliente) {
                foreach ($coches as $coche) {
                    Coche::create([
                        'matricula' => $coche['matricula'],
                        'marca' => $coche['marca'],
                        'modelo' => $coche['modelo'],
                        'color' => $coche['color'],
                        'precio' => $coche['precio'],
                        'cliente_id' => $cliente->id,
                    ]);
                }
            }
        }
    }
}
