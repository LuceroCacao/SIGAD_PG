<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Homework;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class HomeworkController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id'  => ['required','integer','exists:courses,id'],
            'student_id' => ['required','integer','exists:students,id'],
            'date'       => ['required','date'],
            'status'     => ['required','in:Pendiente,Entregado,Atrasado,Incompleto'],
            'note'       => ['nullable','string','max:500'],
        ],[],[
            'course_id'  => 'curso',
            'student_id' => 'estudiante',
            'date'       => 'fecha',
            'status'     => 'estado',
            'note'       => 'nota',
        ]);

        // teacher_id (solo si la tabla homeworks lo tiene)
        $teacherId = null;
        if (Schema::hasColumn('homeworks', 'teacher_id')) {
            if (Schema::hasColumn('courses', 'teacher_id')) {
                $teacherId = Course::where('id', $data['course_id'])->value('teacher_id');
            }
            if (!$teacherId && Auth::check() && Schema::hasColumn('teachers','user_id')) {
                $teacherId = Teacher::where('user_id', Auth::id())->value('id');
            }
        }

        $where = [
            'course_id'  => $data['course_id'],
            'student_id' => $data['student_id'],
            'date'       => $data['date'],
        ];

        $values = [
            'status' => $data['status'],
            'note'   => $data['note'] ?? null,
        ];

        if (Schema::hasColumn('homeworks', 'teacher_id')) {
            $values['teacher_id'] = $teacherId;
        }

        Homework::updateOrCreate($where, $values);

        return back()->with('success', 'Tarea registrada/actualizada correctamente.');
    }
}
