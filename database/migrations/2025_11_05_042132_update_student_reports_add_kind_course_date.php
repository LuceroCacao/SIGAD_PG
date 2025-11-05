<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentReportController extends Controller
{
    // GET /api/student-reports/{id}
    // Si viene ?format=pdf, delega a historyPdf (si la tienes implementada)
    public function apiShow($id, Request $request)
    {
        if (strtolower($request->query('format')) === 'pdf') {
            return $this->historyPdf($id, $request);
        }

        $student = DB::table('students')->find($id);
        abort_unless($student, 404, 'Alumno no encontrado');

        $historial = DB::table('student_reports')
            ->select([
                'id',
                'student_id',
                'description',
                // Devolvemos ambos nombres por compatibilidad
                'kind as type',
                'kind',
                'course_id',
                'report_date',
                'created_at',
            ])
            ->where('student_id', $id)
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'student'   => $student,
            'historial' => $historial,
        ]);
    }

    // POST /api/student-reports
    public function apiStore(Request $request)
    {
        // Aceptamos 'type' desde el front, pero escribimos en 'kind'
        $data = $request->validate([
            'student_id'  => 'required|integer|exists:students,id',
            'description' => 'required|string|min:3',
            'type'        => 'nullable|string|in:absence,no_delivery', // viene del front
            'course_id'   => 'nullable|integer',
            'report_date' => 'nullable|date',
        ]);

        $insert = [
            'student_id'  => $data['student_id'],
            'description' => $data['description'],
            'kind'        => $data['type'] ?? 'absence', // <<<<<< clave: guardamos en 'kind'
            'course_id'   => $data['course_id'] ?? null,
            'report_date' => $data['report_date'] ?? now()->toDateString(),
            'created_at'  => now(),
            'updated_at'  => now(),
        ];

        $id = DB::table('student_reports')->insertGetId($insert);

        return response()->json(['message' => 'Registro creado', 'id' => $id], 201);
    }

    // GET /api/student-reports/{id}/pdf
    public function historyPdf($id, Request $request)
    {
        $student = DB::table('students')->find($id);
        abort_unless($student, 404, 'Alumno no encontrado');

        $historial = DB::table('student_reports')
            ->where('student_id', $id)
            ->orderByDesc('created_at')
            ->get();

        // Si estás usando DomPDF y vista 'pdf.student_history'
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.student_history', [
            'student'  => $student,
            'historial'=> $historial,
            'generado' => now()->format('d/m/Y H:i'),
        ])->setPaper('letter');

        $fname = 'historial_'.$student->id.'_'.now()->format('Ymd_His').'.pdf';
        return $pdf->download($fname);
    }
}
