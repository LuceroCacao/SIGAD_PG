<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // 1) Si existe FK sobre teacher_id, suéltala para poder cambiar nullability
            try { $table->dropForeign(['teacher_id']); } catch (\Throwable $e) {}

            // 2) teacher_id -> NULLABLE (si la columna existe)
            if (Schema::hasColumn('attendances', 'teacher_id')) {
                $table->unsignedBigInteger('teacher_id')->nullable()->change();
            }
        });

        // 3) status -> VARCHAR(20) (evita problemas con ENUM)
        if (Schema::hasColumn('attendances', 'status')) {
            // MySQL requiere SQL crudo para modificar tipo si era ENUM
            DB::statement("ALTER TABLE `attendances` MODIFY `status` VARCHAR(20) NULL");
        }
    }

    public function down(): void
    {
        // Reversión “best effort”: si quieres, vuelve a NOT NULL y ENUM.
        // ¡Omitir si ya hay datos null o valores no contemplados por tu antiguo enum!
        // Aquí solo documentamos; no forzamos para no romper datos.
    }
};
