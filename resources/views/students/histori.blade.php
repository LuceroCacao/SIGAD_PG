<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Homework;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentReportController extends Controller
{
    // Pantalla para el director: elegir grado + alumno y ver historial
    public function index()
    {
        $grades = Grade::orderBy('nivel')->orderBy('nombre')->orderBy('seccion')->get();

        return view('reports.students.history', compact('grades'));
    }

    // JSON con el historial de un alumno (asistencias + tareas)
    public function history(Student $student)
    {
        $attendance = Attendance::query()
            ->join('courses','courses.id','=','attendances.course_id')
            ->where('attendances.student_id', $student->id)
            ->orderByDesc('attendances.date')
            ->limit(100)
            ->get([
                'attendances.id',
                'attendances.date',
                'attendances.status',
                'attendances.note',
                'courses.nombre as curso',
            ]);

        $homework = Homework::query()
            ->join('courses','courses.id','=','homeworks.course_id')
            ->where('homeworks.student_id', $student->id)
            ->orderByDesc('homeworks.date')
            ->limit(100)
            ->get([
                'homeworks.id',
                'homeworks.date',
                'homeworks.status',
                'homeworks.note',
                'courses.nombre as curso',
            ]);

        return response()->json([
            'student'    => ['id'=>$student->id,'nombre'=>$student->name],
            'attendance' => $attendance,
            'homework'   => $homework,
        ]);
    }
}
