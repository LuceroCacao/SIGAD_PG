<?php

namespace App\Imports;

use Illuminate\Support\Facades\DB;
use App\Models\Student;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements OnEachRow, WithHeadingRow
{
    public function onRow(Row $row)
    {
        // Normaliza encabezados
        $r = array_change_key_case($row->toArray(), CASE_LOWER);

        // Acepta español/inglés para código y nombre
        $name = $r['name'] ?? $r['nombre'] ?? null;
        $code = $r['personal_code'] ?? $r['codigo_personal'] ?? $r['codigo'] ?? null;

        if (!$name || !$code) {
            return; // fila incompleta -> saltar
        }

        // ===== Resolver grade_id si viene en el archivo =====
        $gradeId = null;

        // Opción 1: viene numérico directamente
        if (isset($r['grade_id']) && is_numeric($r['grade_id'])) {
            $gradeId = (int) $r['grade_id'];
        } elseif (isset($r['grado_id']) && is_numeric($r['grado_id'])) {
            $gradeId = (int) $r['grado_id'];
        }
        // Opción 2: viene como texto (grade/grado). Intentar mapear por nombre y/o sección
        else {
            $gradeText = trim(($r['grade'] ?? $r['grado'] ?? ''));
            if ($gradeText !== '') {
                // Si es "Primero A" separar posible sección al final
                $nombre = $gradeText;
                $seccion = null;

                // Si hay varios tokens, tomar el último como sección (A/B/C) si encaja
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

        // Crear/actualizar alumno
        Student::updateOrCreate(
            ['personal_code' => (string) $code],
            [
                'name'     => trim($name),
                'grade_id' => $gradeId, // puede ser null si no vino o no se encontró
            ]
        );
    }
}
