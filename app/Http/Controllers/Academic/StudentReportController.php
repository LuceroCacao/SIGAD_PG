<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentReportController extends Controller
{
    /**
     * Intenta parsear una fecha probando múltiples formatos.
     * Devuelve 'Y-m-d' o la fecha de hoy si no logra parsear.
     */
    private function parseDateFlexible(?string $rawDate): string
    {
        if (!$rawDate || trim($rawDate) === '') {
            return now()->toDateString();
        }

        $rawDate = trim($rawDate);

        $formats = [
            'Y-m-d',   // 2025-06-01
            'd/m/Y',   // 01/06/2025
            'm/d/Y',   // 06/01/2025 (por si el navegador lo envía así)
            'd-m-Y',   // 01-06-2025
            'm-d-Y',   // 06-01-2025
        ];

        foreach ($formats as $fmt) {
            try {
                return Carbon::createFromFormat($fmt, $rawDate)->format('Y-m-d');
            } catch (\Throwable $e) {
                // intento siguiente formato
            }
        }

        // última salvada: intenta parse libre
        try {
            return Carbon::parse($rawDate)->format('Y-m-d');
        } catch (\Throwable $e) {
            return now()->toDateString();
        }
    }

    /**
     * POST /api/student-reports
     * Crear un reporte individual (inasistencia / no entrega).
     */
    public function apiStore(Request $request)
    {
        try {
            $data = $request->validate([
                'student_id'   => ['required', 'integer', 'exists:students,id'],
                'course_id'    => ['nullable', 'integer', 'exists:courses,id'],
                'kind'         => ['required', 'in:absence,no_delivery'],
                'report_date'  => ['nullable', 'string'],
                'description'  => ['nullable', 'string', 'max:500'],
            ]);

            // Parse seguro de la fecha
            $reportDate = $this->parseDateFlexible($data['report_date'] ?? null);

            // Insert
            $id = DB::table('student_reports')->insertGetId([
                'student_id'  => $data['student_id'],
                'course_id'   => $data['course_id'] ?? null,
                'kind'        => $data['kind'],
                'description' => $data['description'] ?? null,
                'report_date' => $reportDate,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            // Devuelvo el registro recién creado con joins mínimos
            $created = DB::table('student_reports as r')
                ->leftJoin('students as s', 's.id', '=', 'r.student_id')
                ->leftJoin('courses as c', 'c.id', '=', 'r.course_id')
                ->select(
                    'r.id',
                    'r.kind',
                    'r.description',
                    'r.report_date',
                    'r.created_at',
                    's.id as student_id',
                    's.personal_code as student_code',
                    's.name as student_name',
                    'c.id as course_id',
                    'c.nombre as course_name'
                )
                ->where('r.id', $id)
                ->first();

            return response()->json(['data' => $created], 201);

        } catch (\Throwable $e) {
            Log::error('API /student-reports store error', ['msg' => $e->getMessage()]);
            return response()->json([
                'message' => 'No se pudo crear el reporte.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/student-reports/{id}
     * Historial por alumno.
     */
    public function apiShow($studentId)
    {
        try {
            $student = DB::table('students as s')
                ->leftJoin('grades as g', 'g.id', '=', 's.grade_id')
                ->select(
                    's.id',
                    's.personal_code',
                    's.name',
                    'g.id as grade_id',
                    'g.nombre as grade_name',
                    'g.nivel as grade_level'
                )
                ->where('s.id', $studentId)
                ->first();

            if (!$student) {
                return response()->json(['message' => 'Alumno no encontrado.'], 404);
            }

            $reports = DB::table('student_reports as r')
                ->leftJoin('courses as c', 'c.id', '=', 'r.course_id')
                ->select(
                    'r.id', 'r.kind', 'r.description', 'r.report_date', 'r.created_at',
                    'c.id as course_id', 'c.nombre as course_name'
                )
                ->where('r.student_id', $studentId)
                ->orderBy('r.report_date', 'desc')
                ->orderBy('r.id', 'desc')
                ->get();

            return response()->json([
                'student' => $student,
                'reports' => $reports,
            ]);

        } catch (\Throwable $e) {
            Log::error('API /student-reports show error', ['msg' => $e->getMessage()]);
            return response()->json(['message' => 'Error al obtener historial.'], 500);
        }
    }

    /**
     * GET /api/student-reports/{id}/pdf
     * Genera el PDF del historial del alumno {id}.
     */
    public function historyPdf($studentId)
    {
        try {
            $student = DB::table('students as s')
                ->leftJoin('grades as g', 'g.id', '=', 's.grade_id')
                ->select(
                    's.id',
                    's.personal_code',
                    's.name',
                    'g.nombre as grade_name',
                    'g.nivel as grade_level'
                )
                ->where('s.id', $studentId)
                ->first();

            if (!$student) {
                return response()->json(['message' => 'Alumno no encontrado.'], 404);
            }

            $reports = DB::table('student_reports as r')
                ->leftJoin('courses as c', 'c.id', '=', 'r.course_id')
                ->select(
                    'r.kind',
                    'r.description',
                    'r.report_date',
                    'r.created_at',
                    'c.nombre as course_name'
                )
                ->where('r.student_id', $studentId)
                ->orderBy('r.report_date', 'desc')
                ->orderBy('r.id', 'desc')
                ->get();

            $pdf = Pdf::loadView('pdf.student_history', [
                'student' => $student,
                'reports' => $reports,
                'generated_at' => now(),
            ])->setPaper('letter');

            $filename = 'historial_'.$student->personal_code.'.pdf';
            return $pdf->download($filename);

        } catch (\Throwable $e) {
            Log::error('API /student-reports pdf error', ['msg' => $e->getMessage()]);
            return response()->json(['message' => 'No se pudo generar el PDF.'], 500);
        }
    }
}
