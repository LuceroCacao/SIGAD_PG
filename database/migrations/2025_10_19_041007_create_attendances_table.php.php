<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->date('fecha');
            $table->enum('estado', ['presente','ausente','justificado'])->default('presente');
            $table->string('observacion')->nullable();
            $table->timestamps();

            $table->unique(['course_id','student_id','fecha']); // 1 registro por día/curso/alumno
        });
    }
    public function down(): void { Schema::dropIfExists('attendances'); }
};
