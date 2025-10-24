<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'            => $this->faker->name(),
            'codigo_personal' => $this->faker->unique()->numerify('STU#####'),
            'grade_id'        => null, // lo llenamos en el seeder
        ];
    }
}
