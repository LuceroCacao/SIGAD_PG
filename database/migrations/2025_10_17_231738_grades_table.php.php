<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 160);
            $table->string('nivel', 60)->nullable();     // Primaria/Básico/Diversificado
            $table->string('seccion', 20)->nullable();   // A, B, etc.
            $table->string('turno', 40)->nullable();     // Matutino/Vespertino
            $table->unsignedSmallInteger('anio')->nullable();
            $table->unsignedSmallInteger('capacidad')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
