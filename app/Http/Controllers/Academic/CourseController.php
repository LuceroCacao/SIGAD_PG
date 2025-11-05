<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{
    /**
     * GET /api/courses
     * Devuelve cursos con llaves EXACTAS que el front espera:
     * id, codigo, nombre, grado
     */
    public function apiIndex()
    {
        try {
            $rows = DB::table('courses as c')
                ->leftJoin('grades as g', 'g.id', '=', 'c.grade_id')
                ->select([
                    'c.id',
                    DB::raw('c.codigo as codigo'),
                    DB::raw('c.nombre as nombre'),
                    DB::raw('COALESCE(g.nombre, "—") as grado'),
                    // Campos extra (por si luego los necesitas)
                    'c.grade_id',
                    'c.anio',
                    'c.jornada',
                    'c.ciclo',
                ])
                ->orderBy('c.nombre')
                ->get();

            return response()->json(['data' => $rows]);
        } catch (\Throwable $e) {
            logger()->error('API /courses error', ['msg' => $e->getMessage()]);
            return response()->json(['message' => 'Error al obtener cursos'], 500);
        }
    }

    /**
     * POST /api/courses
     * Crea un curso con defaults seguros (soluciona el error del campo anio).
     */
    public function apiStore(Request $request)
    {
        try {
            $payload = [
                'codigo'   => $request->input('codigo', $request->input('code')),
                'nombre'   => $request->input('nombre', $request->input('name')),
                'grade_id' => $request->input('grade_id'),
                'anio'     => (int) $request->input('anio', now()->year),
                'jornada'  => $request->input('jornada', null),
                'ciclo'    => $request->input('ciclo', null),
            ];

            $validated = validator($payload, [
                'codigo'   => 'nullable|string|max:50|unique:courses,codigo',
                'nombre'   => 'required|string|max:255',
                'grade_id' => 'nullable|integer|exists:grades,id',
                'anio'     => 'required|integer|min:2000|max:2100',
                'jornada'  => 'nullable|string|max:50',
                'ciclo'    => 'nullable|string|max:50',
            ])->validate();

            $id = DB::table('courses')->insertGetId([
                'codigo'     => $validated['codigo'] ?? null,
                'nombre'     => $validated['nombre'],
                'grade_id'   => $validated['grade_id'] ?? null,
                'anio'       => $validated['anio'],
                'jornada'    => $validated['jornada'] ?? null,
                'ciclo'      => $validated['ciclo'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['message' => 'Curso creado correctamente', 'id' => $id], 201);
        } catch (\Throwable $e) {
            logger()->error('API /courses store error', ['msg' => $e->getMessage()]);
            return response()->json([
                'message' => 'Error al crear el curso',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
