<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GradeController extends Controller
{
    /**
     * GET /api/grades
     * Devuelve los grados con los nombres reales de columnas de tu tabla.
     */
    public function apiIndex()
    {
        try {
            $grades = DB::table('grades')
                ->select('id', 'nombre', 'nivel', 'seccion', 'turno', 'anio', 'capacidad')
                ->orderBy('id')
                ->get();

            return response()->json(['data' => $grades]);
        } catch (\Throwable $e) {
            logger()->error('API /grades index', ['msg' => $e->getMessage()]);
            return response()->json(['message' => 'Error al obtener grados'], 500);
        }
    }

    /**
     * POST /api/grades
     * Crea un grado. Campos según tu tabla: nombre, nivel, seccion, turno, anio, capacidad.
     */
    public function apiStore(Request $request)
    {
        try {
            $data = $request->validate([
                'nombre'     => 'required|string|max:150',
                'nivel'      => [
                    'required','string','max:40',
                    Rule::in(['Básico','Diversificado','Primaria','Preprimaria']),
                ],
                'seccion'    => 'nullable|string|max:10',
                'turno'      => 'nullable|string|max:40',
                'anio'       => 'nullable|integer|min:1900|max:2100',
                'capacidad'  => 'nullable|integer|min:1|max:200',
            ]);

            $id = DB::table('grades')->insertGetId([
                'nombre'     => $data['nombre'],
                'nivel'      => $data['nivel'],
                'seccion'    => $data['seccion']   ?? null,
                'turno'      => $data['turno']     ?? null,
                'anio'       => $data['anio']      ?? null,
                'capacidad'  => $data['capacidad'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['message' => 'Grado creado', 'id' => $id], 201);

        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json(['message' => 'Validación falló', 'errors' => $ve->errors()], 422);
        } catch (\Throwable $e) {
            logger()->error('API /grades store', ['msg' => $e->getMessage()]);
            return response()->json(['message' => 'Error al crear grado'], 500);
        }
    }

    /**
     * (Opcional) Si luego quieres editar:
     * PUT /api/grades/{id}
     */
    public function apiUpdate($id, Request $request)
    {
        try {
            $grade = DB::table('grades')->find($id);
            abort_unless($grade, 404, 'Grado no encontrado');

            $data = $request->validate([
                'nombre'     => 'sometimes|required|string|max:150',
                'nivel'      => ['sometimes','required','string','max:40',
                    Rule::in(['Básico','Diversificado','Primaria','Preprimaria']),
                ],
                'seccion'    => 'nullable|string|max:10',
                'turno'      => 'nullable|string|max:40',
                'anio'       => 'nullable|integer|min:1900|max:2100',
                'capacidad'  => 'nullable|integer|min:1|max:200',
            ]);

            DB::table('grades')->where('id', $id)->update([
                'nombre'     => $data['nombre']     ?? $grade->nombre,
                'nivel'      => $data['nivel']      ?? $grade->nivel,
                'seccion'    => array_key_exists('seccion',$data)   ? $data['seccion']   : $grade->seccion,
                'turno'      => array_key_exists('turno',$data)     ? $data['turno']     : $grade->turno,
                'anio'       => array_key_exists('anio',$data)      ? $data['anio']      : $grade->anio,
                'capacidad'  => array_key_exists('capacidad',$data) ? $data['capacidad'] : $grade->capacidad,
                'updated_at' => now(),
            ]);

            return response()->json(['message' => 'Grado actualizado']);
        } catch (\Throwable $e) {
            logger()->error('API /grades update', ['msg' => $e->getMessage()]);
            return response()->json(['message' => 'Error al actualizar grado'], 500);
        }
    }
}
