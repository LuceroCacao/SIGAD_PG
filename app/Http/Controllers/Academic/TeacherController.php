<?php
// app/Http/Controllers/Academic/TeacherController.php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TeacherController extends Controller
{
    /**
     * GET /api/teachers
     * Devuelve todos los docentes registrados
     */
    public function apiIndex()
    {
        try {
            $teachers = DB::table('teachers')
                ->select('id', 'code', 'name', 'email')
                ->orderBy('name', 'asc')
                ->get();

            return response()->json(['data' => $teachers]);
        } catch (\Throwable $e) {
            Log::error('Error al obtener docentes', ['msg' => $e->getMessage()]);
            return response()->json(['message' => 'Error al obtener docentes'], 500);
        }
    }

    /**
     * POST /api/teachers
     * Crea un nuevo docente
     */
    public function apiStore(Request $request)
    {
        try {
            $data = $request->validate([
                'code'  => 'required|string|max:100|unique:teachers,code',
                'name'  => 'required|string|max:255',
                'email' => 'nullable|email|max:255',
            ]);

            $id = DB::table('teachers')->insertGetId([
                'code'       => $data['code'],
                'name'       => $data['name'],
                'email'      => $data['email'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['message' => 'Docente creado correctamente', 'id' => $id], 201);
        } catch (\Throwable $e) {
            Log::error('Error al crear docente', ['msg' => $e->getMessage()]);
            return response()->json(['message' => 'No se pudo crear el docente'], 500);
        }
    }

    /**
     * GET /api/teachers/{id}
     * Devuelve un docente específico
     */
    public function apiShow($id)
    {
        try {
            $teacher = DB::table('teachers')
                ->select('id', 'code', 'name', 'email')
                ->where('id', $id)
                ->first();

            if (!$teacher) {
                return response()->json(['message' => 'Docente no encontrado'], 404);
            }

            return response()->json($teacher);
        } catch (\Throwable $e) {
            Log::error('Error al mostrar docente', ['msg' => $e->getMessage()]);
            return response()->json(['message' => 'Error al obtener docente'], 500);
        }
    }

    /**
     * PUT /api/teachers/{id}
     * Actualiza un docente
     */
    public function apiUpdate($id, Request $request)
    {
        try {
            $data = $request->validate([
                'code'  => 'required|string|max:100|unique:teachers,code,' . $id,
                'name'  => 'required|string|max:255',
                'email' => 'nullable|email|max:255',
            ]);

            DB::table('teachers')
                ->where('id', $id)
                ->update([
                    'code'       => $data['code'],
                    'name'       => $data['name'],
                    'email'      => $data['email'] ?? null,
                    'updated_at' => now(),
                ]);

            return response()->json(['message' => 'Docente actualizado correctamente']);
        } catch (\Throwable $e) {
            Log::error('Error al actualizar docente', ['msg' => $e->getMessage()]);
            return response()->json(['message' => 'No se pudo actualizar el docente'], 500);
        }
    }

    /**
     * DELETE /api/teachers/{id}
     * Elimina un docente
     */
    public function apiDestroy($id)
    {
        try {
            DB::table('teachers')->where('id', $id)->delete();
            return response()->json(['message' => 'Docente eliminado correctamente']);
        } catch (\Throwable $e) {
            Log::error('Error al eliminar docente', ['msg' => $e->getMessage()]);
            return response()->json(['message' => 'No se pudo eliminar el docente'], 500);
        }
    }
}
