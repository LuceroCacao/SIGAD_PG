<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Modelos base del SIGAD
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Grade;
use App\Models\Course;

// Si tienes estos módulos, se usarán; si no, devolvemos ceros
use App\Models\Attendance;
use App\Models\Homework;

class DashboardStatsController extends Controller
{
    /**
     * Endpoint único del dashboard.
     * Compatible con tu payload actual y con el front “pro”:
     * - totals, asistencia, tareas  (tu versión)
     * - kpis, recentStudents, topGrades (front pro)
     */
    public function __invoke(Request $request)
    {
        $hoy = now()->toDateString();

        // === KPIs base ===
        $studentsCount = Student::count();
        $teachersCount = Teacher::count();
        $gradesCount   = Grade::count();
        $coursesCount  = Course::count();

        // === Totales al estilo que ya tenías ===
        $totals = [
            'cursos'   => $coursesCount,
            'alumnos'  => $studentsCount,
            'docentes' => $teachersCount,
        ];

        // === Asistencia y tareas (si existen tablas/modelos) ===
        $asistenciasHoy = 0;
        $ausentesHoy    = 0;
        $tareasHoy      = 0;
        $noEntregaronHoy = 0;

        try {
            if (class_exists(Attendance::class)) {
                $asistenciasHoy = Attendance::whereDate('fecha', $hoy)->count();
                $ausentesHoy    = Attendance::whereDate('fecha', $hoy)
                                    ->where('estado','ausente')->count();
            }
        } catch (\Throwable $e) {
            // silenciar si no hay tabla/columna
        }

        try {
            if (class_exists(Homework::class)) {
                $tareasHoy = Homework::whereDate('fecha_entrega', $hoy)->count();

                // relación pivot homework_student (ajusta si tu tabla se llama distinto)
                $noEntregaronHoy = DB::table('homework_student')
                    ->join('homeworks','homeworks.id','=','homework_student.homework_id')
                    ->whereDate('homeworks.fecha_entrega', $hoy)
                    ->where('homework_student.estado','no_entregada')
                    ->count();
            }
        } catch (\Throwable $e) {
            // silenciar si no hay tabla/columna
        }

        // === Listas para cards (front pro) ===
        $recentStudents = Student::with(['grade:id,nombre as name,name'])
            ->latest('id')
            ->take(5)
            ->get(['id','name','personal_code','grade_id']);

        $topGrades = Grade::withCount('students')
            ->orderByDesc('students_count')
            ->take(5)
            ->get(['id','nombre as name','nivel']);

        return response()->json([
            // Tu payload original
            'totals' => $totals,
            'asistencia' => [
                'registros_hoy' => $asistenciasHoy,
                'ausentes_hoy'  => $ausentesHoy,
            ],
            'tareas' => [
                'con_entrega_hoy'   => $tareasHoy,
                'no_entregaron_hoy' => $noEntregaronHoy,
            ],

            // Payload para el dashboard pro
            'kpis' => [
                'students' => $studentsCount,
                'teachers' => $teachersCount,
                'grades'   => $gradesCount,
                'courses'  => $coursesCount,
            ],
            'recentStudents' => $recentStudents,
            'topGrades'      => $topGrades,

            'generated_at'   => now()->toDateTimeString(),
        ]);
    }
}
