<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('courses', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('title');
            $t->unsignedBigInteger('teacher_id')->nullable();
            $t->integer('credits')->default(3);
            $t->timestamps();

            $t->foreign('teacher_id')->references('id')->on('teachers')->nullOnDelete();
        });
    }
    public function down(): void { Schema::dropIfExists('courses'); }
};
