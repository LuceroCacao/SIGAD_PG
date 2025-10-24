<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Homework;
use App\Models\Student;
use App\Models\Grade;
use Illuminate\Http\Request;

class StudentReportController extends Controller
{
    /**
     * Pantalla del director para ver historial por alumno.
     * Muestra select de grados y (vía JS) carga estudiantes.
     */
    public function index(Request $request)
    {
        $grades = Grade::select(['id','nombre','seccion','nivel'])
            ->orderBy('nivel')->orderBy('nombre')->orderBy('seccion')->get();

        // Preselección si llega por querystring (&grade_id= / &student_id=)
        $initialGradeId   = (string)($request->query('grade_id')   ?? ($grades->first()->id ?? ''));
        $initialStudentId = (string)($request->query('student_id') ?? '');

        return view('reports.history', compact('grades','initialGradeId','initialStudentId'));
    }

    /**
     * JSON de historial por alumno (usado por la vista con fetch)
     * GET /ajax/students/{student}/history
     */
    public function history(Student $student)
    {
        $attendance = Attendance::query()
            ->select(['course_id','student_id','date','status','note'])
            ->where('student_id', $student->id)
            ->orderByDesc('date')
            ->limit(1000)
            ->get()
            ->load('course:id,nombre');

        $homeworks = Homework::query()
            ->select(['course_id','student_id','date','status','note'])
            ->where('student_id', $student->id)
            ->orderByDesc('date')
            ->limit(1000)
            ->get()
            ->load('course:id,nombre');

        return response()->json([
            'student'    => ['id'=>$student->id, 'nombre'=>$student->name],
            'attendance' => $attendance->map(fn($a)=>[
                'date'   => $a->date?->format('Y-m-d'),
                'curso'  => $a->course->nombre ?? (string)$a->course_id,
                'status' => $a->status,
                'note'   => $a->note,
            ]),
            'homeworks'  => $homeworks->map(fn($h)=>[
                'date'   => $h->date?->format('Y-m-d'),
                'curso'  => $h->course->nombre ?? (string)$h->course_id,
                'status' => $h->status,
                'note'   => $h->note,
            ]),
        ]);
    }

    /**
     * PDF del historial (si tienes barryvdh/laravel-dompdf instalado)
     * GET /reports/history/pdf?student=ID
     */
    public function historyPdf(Request $request)
    {
        $studentId = (int)$request->query('student');
        abort_unless($studentId > 0, 404);

        $student = Student::selectRaw('id, name as nombre, grade_id')
            ->with(['grade:id,nombre,seccion,nivel'])
            ->findOrFail($studentId);

        $attendance = Attendance::where('student_id',$studentId)
            ->orderByDesc('date')->limit(1000)->get()->load('course:id,nombre');

        $homeworks  = Homework::where('student_id',$studentId)
            ->orderByDesc('date')->limit(1000)->get()->load('course:id,nombre');

        $html = view('reports.history-pdf', compact('student','attendance','homeworks'))->render();

        if (class_exists(\Dompdf\Dompdf::class)) {
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('letter','portrait');
            $dompdf->render();
            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="historial-alumno-'.$student->id.'.pdf"'
            ]);
        }

        return response($html);
    }
}
