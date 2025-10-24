<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('personal_code')->unique();
            $table->foreignId('grade_id')->nullable()->constrained()->nullOnDelete(); // Carrera/Grado
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('students'); }
};
