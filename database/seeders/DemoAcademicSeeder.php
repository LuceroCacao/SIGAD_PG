<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grade;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Course;

class DemoAcademicSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Grados
        $grades = Grade::factory()->count(4)->create();

        // 2) Docentes
        $teachers = Teacher::factory()->count(6)->create();

        // 3) Cursos por grado
        $grades->each(function ($grade) use ($teachers) {
            $courses = Course::factory()->count(3)->create([
                'grade_id' => $grade->id,
                'ciclo'    => str_contains($grade->nivel, 'Bachillerato') ? 'Diversificado' : 'Básico',
            ]);

            // 4) Asignar 1–2 docentes por curso
            foreach ($courses as $course) {
                $docentesIds = $teachers->random(rand(1,2))->pluck('id')->toArray();
                $pivotData = [];
                foreach ($docentesIds as $tid) {
                    $pivotData[$tid] = ['rol' => $this->randRol()];
                }
                $course->teachers()->sync($pivotData);
            }

            // 5) Alumnos del grado
            $students = Student::factory()->count(12)->create([
                'grade_id' => $grade->id,
            ]);

            // 6) Matricular alumnos en 2–3 cursos del mismo grado
            foreach ($students as $stu) {
                $take = $courses->random(rand(2,3));
                $pivot = [];
                foreach ($take as $c) {
                    $pivot[$c->id] = ['estado' => 'inscrito', 'nota_final' => null];
                }
                $stu->courses()->syncWithoutDetaching($pivot);
            }
        });
    }

    private function randRol(): string
    {
        return collect(['Titular','Auxiliar'])->random();
    }
}
