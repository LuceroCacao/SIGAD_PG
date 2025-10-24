<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CourseController extends Controller
{
    // ====== MÉTODOS RESOURCE BÁSICOS ======
    public function index()
    {
        $courses = Course::latest()->paginate(15);
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        // Para llenar el <select> de grados en courses/create.blade.php
        $grades = Grade::select(['id','nombre','seccion','nivel'])
            ->orderBy('nivel')
            ->orderBy('nombre')
            ->orderBy('seccion')
            ->get();

        return view('courses.create', compact('grades'));
    }

    public function store(Request $request)
    {
        // TODO: tu validación/lógica de guardado
        // Ejemplo mínimo:
        // $data = $request->validate([
        //     'nombre'   => ['required','string','max:255'],
        //     'grade_id' => ['required','exists:grades,id'],
        // ]);
        // Course::create($data);
        // return redirect()->route('courses.index')->with('success', 'Curso creado.');
    }

    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        // TODO: tu lógica de actualización
    }

    public function destroy(Course $course)
    {
        // TODO: tu lógica de eliminación
    }

    // ====== FORM: Asignar docente ======
    public function assignTeachers(Course $course)
    {
        $teachers = Teacher::orderBy('name')->get(['id', 'name']);

        // Si tienes FK teacher_id en courses, pásala para seleccionar por defecto
        $selected = $course->teacher_id ?? null;

        // Si usas many-to-many:
        if (method_exists($course, 'teachers')) {
            $selectedMany = $course->teachers()->pluck('teachers.id')->toArray();
        } else {
            $selectedMany = [];
        }

        return view('courses.assign-teachers', compact('course', 'teachers', 'selected', 'selectedMany'));
    }

    // ====== POST: Guardar docente(s) ======
    public function assignTeachersUpdate(Request $request, Course $course)
    {
        // Caso A: columna FK courses.teacher_id
        if (Schema::hasColumn('courses', 'teacher_id')) {
            $teacherId = $request->input('teacher_id');
            if ($teacherId && !Teacher::where('id', $teacherId)->exists()) {
                return back()->with('error', 'Docente inválido')->withInput();
            }
            $course->teacher_id = $teacherId ?: null;
            $course->save();
        } else {
            // Caso B: many-to-many (pivot course_teacher)
            $ids = (array) $request->input('teachers', []);
            $valid = Teacher::whereIn('id', $ids)->pluck('id')->all();

            if (!method_exists($course, 'teachers')) {
                return back()->with('error', 'Relación teachers() no definida en Course.');
            }
            $course->teachers()->sync($valid);
        }

        return back()->with('success', 'Docente(s) asignado(s) correctamente.');
    }

    // ====== FORM: Inscribir alumnos ======
    public function enrollStudents(Course $course)
    {
        // Lista de alumnos del MISMO grado del curso (evita cruces)
        $students = Student::where('grade_id', $course->grade_id)
            ->orderBy('name')
            ->get(['id', 'name']);

        $selected = method_exists($course, 'students')
            ? $course->students()->pluck('students.id')->toArray()
            : [];

        return view('courses.enroll-students', compact('course', 'students', 'selected'));
    }

    // ====== POST: Guardar alumnos inscritos ======
    public function enrollStudentsUpdate(Request $request, Course $course)
    {
        $ids = (array) $request->input('students', []);

        // limitar a alumnos del grado del curso
        $validIds = Student::where('grade_id', $course->grade_id)
            ->whereIn('id', $ids)
            ->pluck('id')
            ->all();

        if (!method_exists($course, 'students')) {
            return back()->with('error', 'Relación students() no definida en Course.');
        }

        $course->students()->sync($validIds);

        return back()->with('success', 'Alumnos inscritos correctamente.');
    }
}
