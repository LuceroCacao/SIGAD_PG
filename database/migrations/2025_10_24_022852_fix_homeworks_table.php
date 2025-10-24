<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Renombrar homework -> homeworks si aplica
        if (Schema::hasTable('homework') && !Schema::hasTable('homeworks')) {
            Schema::rename('homework', 'homeworks');
        }

        // 2) Crear tabla si no existe
        if (!Schema::hasTable('homeworks')) {
            Schema::create('homeworks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained()->cascadeOnDelete();
                $table->foreignId('student_id')->constrained()->cascadeOnDelete();
                $table->foreignId('teacher_id')->nullable()->constrained()->nullOnDelete();
                $table->date('date');
                $table->enum('status', ['delivered','missing','late'])->default('missing');
                $table->string('note', 500)->nullable();
                $table->timestamps();
                $table->unique(['course_id','student_id','date'], 'homeworks_csd_unique');
            });
            return;
        }

        // 3) Asegurar columnas requeridas (idempotente)
        Schema::table('homeworks', function (Blueprint $table) {
            if (!Schema::hasColumn('homeworks', 'course_id')) {
                $table->foreignId('course_id')->after('id')->constrained()->cascadeOnDelete();
            }
            if (!Schema::hasColumn('homeworks', 'student_id')) {
                $table->foreignId('student_id')->after('course_id')->constrained()->cascadeOnDelete();
            }
            if (!Schema::hasColumn('homeworks', 'teacher_id')) {
                $table->foreignId('teacher_id')->nullable()->after('student_id')->constrained()->nullOnDelete();
            }
            if (!Schema::hasColumn('homeworks', 'date')) {
                $table->date('date')->after('teacher_id');
            }
            if (!Schema::hasColumn('homeworks', 'status')) {
                $table->enum('status', ['delivered','missing','late'])->default('missing')->after('date');
            }
            if (!Schema::hasColumn('homeworks', 'note')) {
                $table->string('note', 500)->nullable()->after('status');
            }
        });

        // 4) Asegurar índice único SIN Doctrine
        $db = DB::getDatabaseName();
        $exists = DB::scalar("
            SELECT COUNT(1)
            FROM information_schema.statistics
            WHERE table_schema = ? AND table_name = 'homeworks' AND index_name = 'homeworks_csd_unique'
        ", [$db]);

        if (!$exists) {
            Schema::table('homeworks', function (Blueprint $table) {
                // usa un nombre corto para evitar choques con nombres generados
                $table->unique(['course_id','student_id','date'], 'homeworks_csd_unique');
            });
        }
    }

    public function down(): void
    {
        // No hacemos nada destructivo para evitar pérdida de datos.
        // Si lo necesitas: Schema::dropIfExists('homeworks');
    }
};
