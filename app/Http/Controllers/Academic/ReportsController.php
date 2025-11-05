<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    /**
     * GET /api/reports/general?date=YYYY-MM-DD
     * Devuelve:
     * {
     *   "date": "2025-11-04",
     *   "totals": {"alumnos":N,"docentes":N,"grados":N,"cursos":N},
     *   "absences": [],
     *   "not_delivered": [],
     *   "generated_at": "YYYY-MM-DD HH:MM:SS"
     * }
     *
     * NOTA: De momento absences y not_delivered quedan vacíos.
     * Cuando tengas tablas de asistencia/tareas, aquí haces los JOINs.
     */
    public function apiGeneral(Request $request)
    {
        $date = $request->query('date', now()->toDateString());

        // Totales seguros (si alguna tabla no existe, devuelve 0)
        $totals = [
            'alumnos'  => $this->safeCount('students'),
            'docentes' => $this->safeCount('teachers'),
            'grados'   => $this->safeCount('grades'),
            'cursos'   => $this->safeCount('courses'),
        ];

        return response()->json([
            'date'          => $date,
            'totals'        => $totals,
            'absences'      => [], // ← Integra aquí cuando tengas asistencia
            'not_delivered' => [], // ← Integra aquí cuando tengas tareas
            'generated_at'  => now()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * GET /api/reports/export?format=csv|json (opcional)
     * Export simple de lo mismo de apiGeneral pero en CSV si se pide.
     */
    public function export(Request $request)
    {
        $format = strtolower($request->query('format', 'json'));
        $date   = $request->query('date', now()->toDateString());

        $payload = [
            'date'          => $date,
            'totals'        => [
                'alumnos'  => $this->safeCount('students'),
                'docentes' => $this->safeCount('teachers'),
                'grados'   => $this->safeCount('grades'),
                'cursos'   => $this->safeCount('courses'),
            ],
            'absences'      => [],
            'not_delivered' => [],
            'generated_at'  => now()->format('Y-m-d H:i:s'),
        ];

        if ($format === 'csv') {
            $rows = [
                ['Campo', 'Valor'],
                ['date', $payload['date']],
                ['alumnos', $payload['totals']['alumnos']],
                ['docentes', $payload['totals']['docentes']],
                ['grados', $payload['totals']['grados']],
                ['cursos', $payload['totals']['cursos']],
                ['generated_at', $payload['generated_at']],
            ];

            $headers = [
                'Content-Type'        => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename=reporte_general.csv',
            ];

            return response()->stream(function () use ($rows) {
                $out = fopen('php://output', 'w');
                fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM
                foreach ($rows as $r) fputcsv($out, $r);
                fclose($out);
            }, 200, $headers);
        }

        // Por defecto JSON
        return response()->json($payload);
    }

    private function safeCount(string $table): int
    {
        try {
            return DB::table($table)->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}
