<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Asegurar columna `date`
        if (Schema::hasColumn('attendances', 'fecha') && ! Schema::hasColumn('attendances', 'date')) {
            // Solo renombra si NO existe ya `date`
            Schema::table('attendances', function (Blueprint $table) {
                $table->renameColumn('fecha', 'date');
            });
        } elseif (! Schema::hasColumn('attendances', 'date')) {
            // Si no existe ni `fecha` ni `date`, crea `date`
            Schema::table('attendances', function (Blueprint $table) {
                $table->date('date')->after('student_id');
            });
        }

        // 2) Asegurar columnas opcionales (no falla si ya existen)
        Schema::table('attendances', function (Blueprint $table) {
            if (! Schema::hasColumn('attendances', 'teacher_id')) {
                $table->unsignedBigInteger('teacher_id')->nullable()->after('date');
            }
            if (! Schema::hasColumn('attendances', 'status')) {
                $table->enum('status', ['present','absent','late','excused'])
                      ->default('present')->after('teacher_id');
            }
            if (! Schema::hasColumn('attendances', 'note')) {
                $table->string('note', 500)->nullable()->after('status');
            }
        });

        // 3) Asegurar índice único (solo si no existe)
        if (! $this->indexExists('attendances', 'attendances_unique_per_day')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->unique(['course_id','student_id','date'], 'attendances_unique_per_day');
            });
        }
    }

    public function down(): void
    {
        // El down intenta revertir sin romper si no existe algo
        if ($this->indexExists('attendances', 'attendances_unique_per_day')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->dropUnique('attendances_unique_per_day');
            });
        }

        // Si quieres revertir el rename, hazlo solo si no existe 'fecha' y sí 'date'
        if (! Schema::hasColumn('attendances', 'fecha') && Schema::hasColumn('attendances', 'date')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->renameColumn('date', 'fecha');
            });
        }
    }

    private function indexExists(string $table, string $index): bool
    {
        $dbName = DB::getDatabaseName();
        $res = DB::select(
            'SELECT COUNT(1) AS cnt FROM information_schema.statistics
             WHERE table_schema = ? AND table_name = ? AND index_name = ?',
            [$dbName, $table, $index]
        );

        return !empty($res) && (int)$res[0]->cnt > 0;
    }
};
