<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Crear la columna personal_code si no existe
        if (!Schema::hasColumn('students', 'personal_code')) {
            Schema::table('students', function (Blueprint $table) {
                // la creamos nullable temporalmente para poder copiar datos
                $table->string('personal_code', 50)->nullable()->after('name');
            });
        }

        // 2) Copiar datos desde codigo_personal si existiera
        if (Schema::hasColumn('students', 'codigo_personal')) {
            DB::statement("UPDATE students 
                           SET personal_code = codigo_personal 
                           WHERE (personal_code IS NULL OR personal_code = '') 
                             AND codigo_personal IS NOT NULL AND codigo_personal <> ''");
        }

        // 3) Asegurar que no queden valores NULL/vacíos antes de volver NOT NULL
        DB::statement("UPDATE students 
                       SET personal_code = CONCAT('MISSING_', id) 
                       WHERE personal_code IS NULL OR personal_code = ''");

        // 4) Volver la columna NOT NULL (sin usar change())
        //    -> MySQL/MariaDB: ALTER TABLE ... MODIFY ...
        DB::statement("ALTER TABLE students 
                       MODIFY personal_code VARCHAR(50) NOT NULL");

        // 5) Crear índice único; si ya existe, ignoramos el error
        try {
            DB::statement("CREATE UNIQUE INDEX students_personal_code_unique 
                           ON students (personal_code)");
        } catch (\Throwable $e) {
            // índice ya existe, ignorar
        }

        // 6) Eliminar la columna antigua si existía
        if (Schema::hasColumn('students', 'codigo_personal')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropColumn('codigo_personal');
            });
        }
    }

    public function down(): void
    {
        // 1) Volver a crear codigo_personal si no existe
        if (!Schema::hasColumn('students', 'codigo_personal')) {
            Schema::table('students', function (Blueprint $table) {
                $table->string('codigo_personal', 50)->nullable()->after('name');
            });
        }

        // 2) Copiar de personal_code a codigo_personal si existe
        if (Schema::hasColumn('students', 'personal_code')) {
            DB::statement("UPDATE students 
                           SET codigo_personal = personal_code 
                           WHERE (codigo_personal IS NULL OR codigo_personal = '')");
        }

        // 3) Quitar índice único de personal_code si existe y borrar la columna
        try {
            DB::statement("ALTER TABLE students 
                           DROP INDEX students_personal_code_unique");
        } catch (\Throwable $e) {
            // índice no existe, ignorar
        }

        if (Schema::hasColumn('students', 'personal_code')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropColumn('personal_code');
            });
        }
    }
};
