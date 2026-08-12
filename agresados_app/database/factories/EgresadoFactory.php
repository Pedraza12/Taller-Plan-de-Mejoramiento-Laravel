<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Ciudad;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Egresado>
 */
class EgresadoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre'           => $this->faker->name(),
            'fechanacimiento'  => $this->faker->date('Y-m-d', '2000-01-01'),
            'correo'           => $this->faker->unique()->safeEmail(),
            'telefono'         => $this->faker->phoneNumber(),
            'direccion'        => $this->faker->address(),
            'nombreLK'         => $this->faker->userName(),
            'nombreFB'         => $this->faker->userName(),
            'linkFB'           => 'https://facebook.com/' . $this->faker->userName(),
            'twitter'          => '@' . $this->faker->userName(),
            'fechafinpregrado' => $this->faker->year(),
            'modalidadgrado'   => $this->faker->randomElement(['Tesis', 'Pasantía', 'Monografía', 'Semillero']),
            'ciudad_id'        => Ciudad::inRandomOrder()->first()?->id ?? 1,
        ];
    }
}
