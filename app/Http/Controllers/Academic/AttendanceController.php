<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class AttendanceController extends Controller
{
    /**
     * Normaliza el estado recibido desde el formulario
     * a lo que realmente guarda la BD (ENUM o TINYINT).
     *
     * Casos contemplados:
     *  - ENUM en inglés: Present | Absent | Late | Excused
     *  - TINYINT (ejemplos): 1=Present, 0=Absent, 2=Late
     *  - Si ya coincide con lo aceptado por la BD, pasa tal cual.
     */
    private function normalizeStatus(string $input)
    {
        $s = trim(mb_strtolower($input));

        // Map UI (ES) -> posibles valores de BD (EN / int)
        // Ajusta aquí si tu ENUM usa otros términos.
        $mapToEnum = [
            'presente' => 'Present',
            'ausente'  => 'Absent',
            'retardo'  => 'Late',
            'tarde'    => 'Late',
            'justificado' => 'Excused',
            // por si la UI ya viene en inglés
            'present'  => 'Present',
            'absent'   => 'Absent',
            'late'     => 'Late',
            'excused'  => 'Excused',
        ];

        // Map UI (ES) -> posible TINYINT
        $mapToInt = [
            'presente' => 1,
            'ausente'  => 0,
            'retardo'  => 2,
            'tarde'    => 2,
        ];

        // Heurística simple: si el valor es numérico, respétalo (TINYINT).
        if (is_numeric($input)) {
            return (int)$input;
        }

        // Intenta enum en inglés primero
        if (isset($mapToEnum[$s])) {
            return $mapToEnum[$s];
        }

        // Fallback a tinyint
        if (isset($mapToInt[$s])) {
            return $mapToInt[$s];
        }

        // Si no sabemos, devuelve tal cual (por si ya viene correcto)
        return $input;
    }

    public function store(Request $request)
    {
        // Validación de entrada desde la UI
        $data = $request->validate([
            'course_id'  => ['required','integer','exists:courses,id'],
            'student_id' => ['required','integer','exists:students,id'],
            'date'       => ['required','date'],
            // Acepta cualquiera; normalizamos luego
            'status'     => ['required'],
            'note'       => ['nullable','string','max:500'],
        ],[],[
            'course_id'  => 'curso',
            'student_id' => 'estudiante',
            'date'       => 'fecha',
            'status'     => 'estado',
            'note'       => 'nota',
        ]);

        // --------- teacher_id (solo si la tabla attendances lo tiene) ----------
        $teacherId = null;

        if (Schema::hasColumn('attendances', 'teacher_id')) {

            // a) Si courses.teacher_id existe, úsalo
            if (Schema::hasColumn('courses', 'teacher_id')) {
                $teacherId = Course::where('id', $data['course_id'])->value('teacher_id');
            }

            // b) Si no, usa el teacher asociado al usuario autenticado (si existe teachers.user_id)
            if (!$teacherId && Auth::check() && Schema::hasColumn('teachers', 'user_id')) {
                $teacherId = Teacher::where('user_id', Auth::id())->value('id');
            }

            // c) Si tu columna attendances.teacher_id es NOT NULL y no logramos un valor,
            //    aquí podrías abortar con un error amable. Si es NULLABLE, lo dejamos en null.
        }

        // --------- Normalización de STATUS a lo que acepta la BD ----------
        $statusDbValue = $this->normalizeStatus((string)$data['status']);

        // Upsert por (course_id, student_id, date)
        $where = [
            'course_id'  => $data['course_id'],
            'student_id' => $data['student_id'],
            'date'       => $data['date'],
        ];

        $values = [
            'status' => $statusDbValue,        // <-- clave: valor que acepta tu BD
            'note'   => $data['note'] ?? null,
        ];

        if (Schema::hasColumn('attendances', 'teacher_id')) {
            $values['teacher_id'] = $teacherId; // puede ir null si tu columna es NULLABLE
        }

        Attendance::updateOrCreate($where, $values);

        return back()->with('success', 'Asistencia guardada correctamente.');
    }
}
