<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('course_student', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();

            // columnas FK con tipos correctos
            $table->unsignedBigInteger('course_id');
            $table->unsignedBigInteger('student_id');

            $table->string('estado')->default('inscrito');
            $table->decimal('nota_final', 5, 2)->nullable();
            $table->timestamps();

            $table->unique(['course_id','student_id']);

            // llaves foráneas explícitas
            $table->foreign('course_id')
                  ->references('id')->on('courses')
                  ->onDelete('cascade');

            $table->foreign('student_id')
                  ->references('id')->on('students')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('course_student', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropForeign(['student_id']);
        });
        Schema::dropIfExists('course_student');
    }
};
