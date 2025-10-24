<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {

        Schema::create('homeworks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->date('fecha_entrega');
            $table->timestamps();
        });

        Schema::create('homework_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('homework_id')->constrained('homeworks')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->enum('estado', ['entregada','no_entregada','tarde'])->default('no_entregada');
            $table->decimal('calificacion',5,2)->nullable();
            $table->string('observacion')->nullable();
            $table->timestamps();

            $table->unique(['homework_id','student_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('homework_student');
        Schema::dropIfExists('homeworks');
    }
};
