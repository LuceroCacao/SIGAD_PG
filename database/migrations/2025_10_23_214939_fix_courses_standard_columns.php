<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'code')) {
                $table->string('code', 30)->unique()->after('id');
            }
            if (!Schema::hasColumn('courses', 'name')) {
                $table->string('name', 120)->after('code');
            }
            if (!Schema::hasColumn('courses', 'grade_id')) {
                $table->foreignId('grade_id')->nullable()->constrained()->nullOnDelete()->after('name');
            }
            if (!Schema::hasColumn('courses', 'shift')) {
                $table->string('shift', 50)->nullable()->after('grade_id');
            }
            if (!Schema::hasColumn('courses', 'cycle')) {
                $table->string('cycle', 50)->nullable()->after('shift');
            }
            if (!Schema::hasColumn('courses', 'year')) {
                $table->integer('year')->nullable()->after('cycle');
            }
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::table('courses', function (Blueprint $table) {
            if (Schema::hasColumn('courses', 'year'))   $table->dropColumn('year');
            if (Schema::hasColumn('courses', 'cycle'))  $table->dropColumn('cycle');
            if (Schema::hasColumn('courses', 'shift'))  $table->dropColumn('shift');
            if (Schema::hasColumn('courses', 'grade_id')) {
                $table->dropConstrainedForeignId('grade_id');
            }
            if (Schema::hasColumn('courses', 'name'))   $table->dropColumn('name');
            if (Schema::hasColumn('courses', 'code'))   $table->dropUnique(['code']);
            if (Schema::hasColumn('courses', 'code'))   $table->dropColumn('code');
        });
        Schema::enableForeignKeyConstraints();
    }
};
