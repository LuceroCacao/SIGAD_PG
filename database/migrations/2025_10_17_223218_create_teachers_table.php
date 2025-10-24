<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('teachers', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('department')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('teachers'); }
};
