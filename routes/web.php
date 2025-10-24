<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Academic\StudentController;
use App\Http\Controllers\Academic\TeacherController;
use App\Http\Controllers\Academic\GradeController;
use App\Http\Controllers\Academic\CourseController;
use App\Http\Controllers\Academic\AttendanceController;
use App\Http\Controllers\Academic\HomeworkController;

use App\Http\Controllers\Academic\ReportsController;
use App\Http\Controllers\Academic\StudentReportController;
use App\Http\Controllers\Ajax\GradeLookupController;

Route::get('/__health', fn () => response()->json(['ok' => true, 'time' => now()]));
Route::get('/', fn () => 'SIGAD backend OK');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    // CRUDs
    Route::resource('students', StudentController::class);
    Route::post('students/import', [StudentController::class, 'import'])->name('students.import');
    Route::get('students/template', [StudentController::class, 'template'])->name('students.template');

    Route::resource('teachers', TeacherController::class);
    Route::resource('grades',   GradeController::class);

    Route::resource('courses',  CourseController::class);
    Route::get('courses/{course}/assign-teachers',  [CourseController::class, 'assignTeachers'])->name('courses.assign-teachers');
    Route::get('courses/{course}/enroll-students',  [CourseController::class, 'enrollStudents'])->name('courses.enroll-students');
    Route::post('courses/{course}/enroll-students', [CourseController::class, 'enrollStudentsUpdate'])->name('courses.enroll-students.update');
    Route::post('courses/{course}/assign-teachers', [CourseController::class, 'assignTeachersUpdate'])->name('courses.assign-teachers.update');

    // ===== Reportes (captura) =====
    Route::get('reports', [ReportsController::class, 'index'])->name('reports.index');

    // Guardar registros
    Route::post('reports/attendance', [AttendanceController::class, 'store'])->name('reports.attendance.store');
    Route::post('reports/homework',   [HomeworkController::class,  'store'])->name('reports.homework.store');

    // AJAX dependientes por grado
    Route::prefix('ajax')->name('ajax.')->group(function () {
        Route::get('grades/{grade}/courses',   [GradeLookupController::class, 'courses'])->name('grades.courses');
        Route::get('grades/{grade}/students',  [GradeLookupController::class, 'students'])->name('grades.students');

        // Historial JSON
        Route::get('students/{student}/history', [StudentReportController::class, 'history'])->name('students.history');
    });

    // ===== Historial del Director + PDF =====
    // FIX: usar index() (antes apuntaba a historyIndex() y no existía)
    Route::get('reports/history',     [StudentReportController::class, 'index'])->name('reports.history');

    // PDF (?student=ID)
    Route::get('reports/history/pdf', [StudentReportController::class, 'historyPdf'])->name('reports.history.pdf');
});

require __DIR__.'/auth.php';
