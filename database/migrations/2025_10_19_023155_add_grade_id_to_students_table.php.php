<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('students') && !Schema::hasColumn('students', 'grade_id')) {
            Schema::table('students', function (Blueprint $table) {
                $table->foreignId('grade_id')
                    ->nullable()
                    ->after('codigo_personal')
                    ->constrained()        // referencia a 'grades.id'
                    ->nullOnDelete();      // si se borra el grado, queda null
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('students') && Schema::hasColumn('students', 'grade_id')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropConstrainedForeignId('grade_id');
            });
        }
    }
};
