<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Columna date para la fecha del pase
            $table->date('date')->after('student_id');
            // Opcional (si no la tienes): quién registró
            if (!Schema::hasColumn('attendances', 'teacher_id')) {
                $table->unsignedBigInteger('teacher_id')->nullable()->after('date');
            }
            // Estado y nota por si faltaran (no falla si ya existen)
            if (!Schema::hasColumn('attendances', 'status')) {
                $table->enum('status', ['present','absent','late','excused'])->default('present')->after('teacher_id');
            }
            if (!Schema::hasColumn('attendances', 'note')) {
                $table->string('note', 500)->nullable()->after('status');
            }

            // Índice único para no duplicar asistencia del mismo alumno en el mismo curso y fecha
            $table->unique(['course_id', 'student_id', 'date'], 'attendances_unique_per_day');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique('attendances_unique_per_day');
            if (Schema::hasColumn('attendances', 'date')) {
                $table->dropColumn('date');
            }
            if (Schema::hasColumn('attendances', 'teacher_id')) {
                $table->dropColumn('teacher_id');
            }
            if (Schema::hasColumn('attendances', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('attendances', 'note')) {
                $table->dropColumn('note');
            }
        });
    }
};
