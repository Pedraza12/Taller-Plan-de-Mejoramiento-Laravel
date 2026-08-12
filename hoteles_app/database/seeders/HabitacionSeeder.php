<?php

namespace Database\Seeders;

use App\Models\Habitacion;
use App\Models\Hotel;
use Illuminate\Database\Seeder;

class HabitacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $habitacionesPorHotel = [
            'Hotel Central' => [
                ['codigo' => 'HAB-101', 'tipo' => 'Individual'],
                ['codigo' => 'HAB-102', 'tipo' => 'Doble'],
                ['codigo' => 'HAB-103', 'tipo' => 'Doble'],
            ],
            'Hotel Sol' => [
                ['codigo' => 'HAB-201', 'tipo' => 'Doble'],
                ['codigo' => 'HAB-202', 'tipo' => 'Suite'],
            ],
            'Hotel Marina' => [
                ['codigo' => 'HAB-301', 'tipo' => 'Doble'],
                ['codigo' => 'HAB-302', 'tipo' => 'Suite'],
            ],
            'Hotel Sierra' => [
                ['codigo' => 'HAB-401', 'tipo' => 'Individual'],
                ['codigo' => 'HAB-402', 'tipo' => 'Doble'],
            ],
            'Gran Hotel Palace' => [
                ['codigo' => 'HAB-501', 'tipo' => 'Suite'],
                ['codigo' => 'HAB-502', 'tipo' => 'Suite Presidencial'],
            ],
        ];

        foreach ($habitacionesPorHotel as $nombreHotel => $habitaciones) {
            $hotel = Hotel::where('nombre', $nombreHotel)->first();

            if ($hotel) {
                foreach ($habitaciones as $habitacion) {
                    Habitacion::create([
                        'codigo' => $habitacion['codigo'],
                        'tipo' => $habitacion['tipo'],
                        'hotel_id' => $hotel->id,
                    ]);
                }
            }
        }
    }
}
