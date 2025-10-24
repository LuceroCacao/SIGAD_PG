<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureCourseBelongsToTeacher
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $course = $request->route('course');

        // Admin/Dirección pasan siempre
        if ($user->hasAnyRole(['admin','direccion'])) {
            return $next($request);
        }

        // Docente: el curso debe estar vinculado a él
        if ($user->hasRole('docente')) {
            $teacher = $user->teacher; // asumiendo relación 1-1 User->Teacher
            if ($teacher && $course->teachers()->where('teachers.id', $teacher->id)->exists()) {
                return $next($request);
            }
        }

        abort(403, 'No autorizado para este curso.');
    }
}
