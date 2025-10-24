<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('homeworks', function (Blueprint $table) {
            try { $table->dropForeign(['teacher_id']); } catch (\Throwable $e) {}
            if (Schema::hasColumn('homeworks', 'teacher_id')) {
                $table->unsignedBigInteger('teacher_id')->nullable()->change();
            }
        });

        if (Schema::hasColumn('homeworks', 'status')) {
            DB::statement("ALTER TABLE `homeworks` MODIFY `status` VARCHAR(20) NULL");
        }
    }

    public function down(): void
    {
        // Igual que arriba: no forzamos reversión para no romper datos.
    }
};
