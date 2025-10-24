<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        $nombres = ['Matemática I','Lengua y Literatura','Computación I','Física','Química','Estudios Sociales','Estadística','Contabilidad'];
        return [
            'nombre'  => $this->faker->randomElement($nombres),
            'codigo'  => strtoupper($this->faker->bothify('CUR-###-??')),
            'grade_id'=> null, // lo llenamos en el seeder
            'jornada' => $this->faker->randomElement(['Matutina','Vespertina']),
            'ciclo'   => $this->faker->randomElement(['Básico','Diversificado']),
            'anio'    => now()->year,
        ];
    }
}
