<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombres'  => $this->faker->firstName(),
            'apellidos'=> $this->faker->lastName(),
            'dpi'      => $this->faker->unique()->numerify('###########'),
            'telefono' => $this->faker->unique()->numerify('4########'),
            'email'    => $this->faker->unique()->safeEmail(),
            'direccion'=> $this->faker->address(),
        ];
    }
}
