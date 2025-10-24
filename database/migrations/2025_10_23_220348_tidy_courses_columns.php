<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Elimina columnas en inglés si aún existen
            if (Schema::hasColumn('courses', 'code')) {
                $table->dropColumn('code');
            }
            if (Schema::hasColumn('courses', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('courses', 'year')) {
                $table->dropColumn('year');
            }
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Si haces rollback, vuelves a crearlas (por si te sirve)
            if (!Schema::hasColumn('courses', 'code')) {
                $table->string('code', 30)->nullable(); // las dejo nullable para evitar el mismo problema
            }
            if (!Schema::hasColumn('courses', 'name')) {
                $table->string('name', 120)->nullable();
            }
            if (!Schema::hasColumn('courses', 'year')) {
                $table->integer('year')->nullable();
            }
        });
    }
};
