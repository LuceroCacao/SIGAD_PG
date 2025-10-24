<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GradeFactory extends Factory
{
    public function definition(): array
    {
        $niveles = ['Primero Básico','Segundo Básico','Tercero Básico','Cuarto Bachillerato','Quinto Bachillerato'];
        $secciones = ['A','B','C'];
        $jornadas = ['Matutina','Vespertina'];

        return [
            'nombre'  => $this->faker->randomElement($niveles).' '.$this->faker->randomElement($secciones),
            'nivel'   => $this->faker->randomElement($niveles),
            'seccion' => $this->faker->randomElement($secciones),
            'jornada' => $this->faker->randomElement($jornadas),
            'anio'    => now()->year,
        ];
    }
}
