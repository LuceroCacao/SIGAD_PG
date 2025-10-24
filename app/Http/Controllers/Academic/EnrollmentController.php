<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    // Formulario de matrícula por curso
    public function edit(Course $course) {
        $students = Student::orderBy('apellidos')->orderBy('nombres')->get();
        $matriculados = $course->students()->pluck('student_id')->toArray();
        return view('courses.enroll-students', compact('course','students','matriculados'));
    }

    // Guarda matrículas (sync)
    public function update(Request $request, Course $course) {
        $data = $request->validate([
            'students' => 'array',
            'students.*' => 'exists:students,id',
        ]);

        $course->students()->sync($data['students'] ?? []);

        return redirect()->route('courses.index')->with('success','Matrícula actualizada.');
    }
}
