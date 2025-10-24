<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;

class CourseAssignmentController extends Controller
{
    // Formulario para asignar docentes a un curso
    public function edit(Course $course)
    {
        $teachers  = Teacher::orderBy('name')->get();
        // pluck del id desde la relación (tabla teachers)
        $asignados = $course->teachers()->pluck('teachers.id')->toArray();

        return view('courses.assign-teachers', compact('course','teachers','asignados'));
    }

    // Guarda asignaciones (sincroniza ManyToMany)
    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'teachers'   => ['array'],
            'teachers.*' => ['exists:teachers,id'],
        ]);

        $course->teachers()->sync($data['teachers'] ?? []);

        return redirect()->route('courses.index')->with('success','Docentes asignados al curso.');
    }
}
