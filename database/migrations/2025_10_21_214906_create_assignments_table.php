<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('assignments', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('course_id');
            $t->unsignedBigInteger('student_id');
            $t->string('term')->default('2025-1');
            $t->decimal('grade', 5, 2)->nullable();
            $t->timestamps();

            $t->foreign('course_id')->references('id')->on('courses')->cascadeOnDelete();
            $t->foreign('student_id')->references('id')->on('students')->cascadeOnDelete();
            $t->unique(['course_id','student_id','term']);
        });
    }
    public function down(): void { Schema::dropIfExists('assignments'); }
};
