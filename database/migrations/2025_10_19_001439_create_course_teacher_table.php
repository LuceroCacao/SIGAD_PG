<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('course_teacher', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            // extras útiles:
            $table->string('rol')->nullable(); // Titular / Auxiliar
            $table->timestamps();

            $table->unique(['course_id','teacher_id']); // evita duplicados
        });
    }
    public function down(): void {
        Schema::dropIfExists('course_teacher');
    }
};
