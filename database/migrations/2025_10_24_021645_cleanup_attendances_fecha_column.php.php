<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Si existe 'fecha', primero la volvemos NULL para que no falle al insertar,
        //    y luego la eliminamos de forma segura usando SQL crudo (sin doctrine/dbal).
        if (Schema::hasColumn('attendances', 'fecha')) {
            try {
                DB::statement("ALTER TABLE `attendances` MODIFY COLUMN `fecha` DATE NULL");
            } catch (\Throwable $e) {
                // ignora si ya era NULL o si la sentencia no aplica
            }

            try {
                DB::statement("ALTER TABLE `attendances` DROP COLUMN `fecha`");
            } catch (\Throwable $e) {
                // ignora si ya fue eliminada
            }
        }

        // 2) Asegurar que exista la columna DATE correcta
        if (! Schema::hasColumn('attendances', 'date')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->date('date')->index();
            });
        }

        // 3) (Opcional pero recomendado) Unicidad por curso/alumno/fecha,
        //    evita duplicados de asistencia en el mismo día.
        //    Primero eliminamos el índice si existiera con otro nombre:
        try {
            DB::statement("ALTER TABLE `attendances` DROP INDEX `attendances_course_student_date_unique`");
        } catch (\Throwable $e) {
            // no existe, continuar
        }

        Schema::table('attendances', function (Blueprint $table) {
            if (! $this->indexExists('attendances', 'attendances_course_student_date_unique')) {
                $table->unique(['course_id', 'student_id', 'date'], 'attendances_course_student_date_unique');
            }
        });
    }

    public function down(): void
    {
        // No recreamos 'fecha'. Solo quitamos el unique si quieres revertir parcialmente.
        try {
            DB::statement("ALTER TABLE `attendances` DROP INDEX `attendances_course_student_date_unique`");
        } catch (\Throwable $e) {}
    }

    // Helper para verificar un índice (por nombre) sin doctrine/dbal
    private function indexExists(string $table, string $index): bool
    {
        $sql = "SHOW INDEX FROM `$table` WHERE Key_name = ?";
        return DB::select($sql, [$index]) !== [];
    }
};
