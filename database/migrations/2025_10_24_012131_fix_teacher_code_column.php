<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Agregar columna 'code' si no existe
        if (!Schema::hasColumn('teachers', 'code')) {
            Schema::table('teachers', function (Blueprint $table) {
                $table->string('code', 50)->nullable()->after('name');
            });
        }

        // Copiar datos de 'codigo' si existía
        if (Schema::hasColumn('teachers', 'codigo')) {
            DB::statement("UPDATE teachers SET code = codigo WHERE code IS NULL OR code = ''");
            
            Schema::table('teachers', function (Blueprint $table) {
                $table->dropColumn('codigo');
            });
        }

        // Asegurar que todos tengan código
        DB::statement("UPDATE teachers SET code = CONCAT('T', id) WHERE code IS NULL OR code = ''");

        // Hacer el campo obligatorio y único
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('code', 50)->nullable(false)->change();
            $table->unique('code', 'teachers_code_unique');
        });
    }

    public function down(): void
    {
        // En caso de rollback, revertir a 'codigo'
        if (!Schema::hasColumn('teachers', 'codigo')) {
            Schema::table('teachers', function (Blueprint $table) {
                $table->string('codigo', 50)->nullable()->after('name');
            });
        }

        if (Schema::hasColumn('teachers', 'code')) {
            DB::statement("UPDATE teachers SET codigo = code WHERE codigo IS NULL OR codigo = ''");

            Schema::table('teachers', function (Blueprint $table) {
                $table->dropUnique('teachers_code_unique');
                $table->dropColumn('code');
            });
        }
    }
};
