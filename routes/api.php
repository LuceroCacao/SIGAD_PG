<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Aquí definimos todas las rutas de la API del sistema SIGAD.
| Estas rutas son accedidas desde el frontend React.
|--------------------------------------------------------------------------
*/

// Controladores académicos
use App\Http\Controllers\Academic\StudentController;
use App\Http\Controllers\Academic\TeacherController;
use App\Http\Controllers\Academic\GradeController;
use App\Http\Controllers\Academic\CourseController;
use App\Http\Controllers\Academic\StudentReportController;
use App\Http\Controllers\Api\DashboardStatsController;

/*
|--------------------------------------------------------------------------
| Endpoints principales del sistema
|--------------------------------------------------------------------------
*/

// === Dashboard general ===
Route::get('/reports/general', [DashboardStatsController::class, 'general']);
Route::get('/reports/export', [DashboardStatsController::class, 'export']);

// === Alumnos ===
Route::get('/students', [StudentController::class, 'apiIndex']);
Route::get('/students/{id}', [StudentController::class, 'apiShow']);
Route::post('/students', [StudentController::class, 'apiStore']);
Route::put('/students/{id}', [StudentController::class, 'apiUpdate']);
Route::delete('/students/{id}', [StudentController::class, 'apiDestroy']);

// === Docentes ===
Route::get('/teachers', [TeacherController::class, 'apiIndex']);
Route::get('/teachers/{id}', [TeacherController::class, 'apiShow']);
Route::post('/teachers', [TeacherController::class, 'apiStore']);
Route::put('/teachers/{id}', [TeacherController::class, 'apiUpdate']);
Route::delete('/teachers/{id}', [TeacherController::class, 'apiDestroy']);

// === Grados ===
Route::get('/grades', [GradeController::class, 'apiIndex']);
Route::get('/grades/{id}', [GradeController::class, 'apiShow']);
Route::post('/grades', [GradeController::class, 'apiStore']);
Route::put('/grades/{id}', [GradeController::class, 'apiUpdate']);
Route::delete('/grades/{id}', [GradeController::class, 'apiDestroy']);

// === Cursos ===
Route::get('/courses', [CourseController::class, 'apiIndex']);
Route::get('/courses/{id}', [CourseController::class, 'apiShow']);
Route::post('/courses', [CourseController::class, 'apiStore']);
Route::put('/courses/{id}', [CourseController::class, 'apiUpdate']);
Route::delete('/courses/{id}', [CourseController::class, 'apiDestroy']);

/*
|--------------------------------------------------------------------------
| Reportes e Historial
|--------------------------------------------------------------------------
| Estas rutas son utilizadas por las vistas de Reportes e Historial del frontend.
|--------------------------------------------------------------------------
*/

// Crear un nuevo reporte (desde la vista "Reportes")
Route::post('/student-reports', [StudentReportController::class, 'apiStore']);

// Obtener historial completo de reportes de un alumno (desde la vista "Historial")
Route::get('/student-reports/{id}', [StudentReportController::class, 'apiShow']);

// Generar y descargar el PDF del historial
Route::get('/student-reports/{id}/pdf', [StudentReportController::class, 'historyPdf']);
