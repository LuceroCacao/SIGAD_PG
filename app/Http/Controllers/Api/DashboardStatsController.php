<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Attendance;
use App\Models\Homework;
use Illuminate\Http\Request;

class DashboardStatsController extends Controller
{
    public function __invoke(Request $request)
    {
        $hoy = now()->toDateString();

        $totals = [
            'cursos'   => Course::count(),
            'alumnos'  => Student::count(),
            'docentes' => Teacher::count(),
        ];

        $asistenciasHoy = Attendance::where('fecha', $hoy)->count();
        $ausentesHoy    = Attendance::where('fecha', $hoy)->where('estado','ausente')->count();

        // tareas con fecha de entrega hoy
        $tareasHoy = Homework::whereDate('fecha_entrega', $hoy)->count();

        // no entregaron hoy (en tareas con entrega hoy)
        $noEntregaronHoy = \DB::table('homework_student')
            ->join('homeworks','homeworks.id','=','homework_student.homework_id')
            ->whereDate('homeworks.fecha_entrega', $hoy)
            ->where('homework_student.estado','no_entregada')
            ->count();

        return response()->json([
            'totals' => $totals,
            'asistencia' => [
                'registros_hoy' => $asistenciasHoy,
                'ausentes_hoy'  => $ausentesHoy,
            ],
            'tareas' => [
                'con_entrega_hoy' => $tareasHoy,
                'no_entregaron_hoy' => $noEntregaronHoy,
            ],
            'generated_at' => now()->toDateTimeString(),
        ]);
    }
}
