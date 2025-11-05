<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Student;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    /**
     * GET /api/students
     * Respuesta: { data: [ {id, code, name, grade}, ... ] }
     */
    public function apiIndex()
    {
        try {
            $students = DB::table('students as s')
                ->leftJoin('grades as g', 'g.id', '=', 's.grade_id')
                ->select([
                    's.id',
                    DB::raw('s.personal_code as code'),
                    's.name',
                    DB::raw('COALESCE(g.nombre, "Sin grado") as grade'),
                ])
                ->orderBy('s.name')
                ->get();

            return response()->json(['data' => $students]);
        } catch (\Throwable $e) {
            logger()->error('API /students error', ['msg' => $e->getMessage()]);
            return response()->json(['message' => 'Error al obtener alumnos'], 500);
        }
    }

    /**
     * GET /api/students/template
     * Descarga CSV ejemplo.
     */
    public function template()
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename=alumnos_template.csv',
        ];

        $callback = function () {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            // Encabezados compatibles
            fputcsv($out, ['personal_code', 'name', 'grade_id', 'grade']);
            // Ejemplos
            fputcsv($out, ['STU001', 'Apellido, Nombre', '3', '']);        // usando grade_id
            fputcsv($out, ['STU002', 'Otro Alumno', '', 'Primero A']);     // usando grade como texto
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * POST /api/students/import
     * Lee CSV/XLSX y crea/actualiza alumnos + asigna grado.
     *
     * Columnas aceptadas (cualquiera de estas variantes):
     * - Código: personal_code | codigo_personal | codigo
     * - Nombre: name | nombre
     * - Grado:  grade_id | grado_id (numérico)  Ó  grade | grado (texto, ej. "Primero A")
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls',
        ]);

        try {
            $collection = Excel::toCollection(null, $request->file('file'));
            if ($collection->isEmpty()) {
                return response()->json(['message' => 'El archivo está vacío'], 422);
            }

            $sheet = $collection[0];
            $inserted = 0;
            $updated  = 0;

            DB::beginTransaction();

            foreach ($sheet as $row) {
                // Normaliza a array y llaves minúsculas
                $r = array_change_key_case((array) $row, CASE_LOWER);

                $name = $r['name'] ?? $r['nombre'] ?? null;
                $code = $r['personal_code'] ?? $r['codigo_personal'] ?? $r['codigo'] ?? null;

                if (!$name || !$code) {
                    // fila sin datos necesarios → saltar
                    continue;
                }

                // Resolver grade_id
                $gradeId = null;

                // 1) numérico directo
                if (isset($r['grade_id']) && is_numeric($r['grade_id'])) {
                    $gradeId = (int) $r['grade_id'];
                } elseif (isset($r['grado_id']) && is_numeric($r['grado_id'])) {
                    $gradeId = (int) $r['grado_id'];
                } else {
                    // 2) texto "grade"/"grado" → buscar por nombre+sección
                    $gradeText = trim(($r['grade'] ?? $r['grado'] ?? ''));
                    if ($gradeText !== '') {
                        $nombre  = $gradeText;
                        $seccion = null;

                        $parts = preg_split('/\s+/', $gradeText);
                        if (count($parts) >= 2) {
                            $possibleSection = strtoupper(end($parts));
                            if (preg_match('/^[A-Z0-9]$/', $possibleSection)) {
                                array_pop($parts);
                                $nombre  = trim(implode(' ', $parts));
                                $seccion = $possibleSection;
                            }
                        }

                        $q = DB::table('grades')->where('nombre', $nombre);
                        if ($seccion !== null) {
                            $q->where('seccion', $seccion);
                        }
                        $gid = $q->value('id');
                        if ($gid) {
                            $gradeId = (int) $gid;
                        }
                    }
                }

                // upsert por personal_code
                $student = Student::where('personal_code', (string) $code)->first();

                if ($student) {
                    $student->name = trim($name);
                    // si no vino grado, no tocar el existente; si vino, actualizar
                    if (!is_null($gradeId)) {
                        $student->grade_id = $gradeId;
                    }
                    $student->save();
                    $updated++;
                } else {
                    DB::table('students')->insert([
                        'personal_code' => (string) $code,
                        'name'          => trim($name),
                        'grade_id'      => $gradeId, // puede ser null
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ]);
                    $inserted++;
                }
            }

            DB::commit();

            return response()->json([
                'message'  => 'Importación completada',
                'inserted' => $inserted,
                'updated'  => $updated,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            logger()->error('Import students error', ['msg' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'No se pudo importar el archivo. Revisa el formato y los encabezados.'], 500);
        }
    }
}
