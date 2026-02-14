<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('jobs', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('family')->nullable();
            $t->text('summary')->nullable();
            $t->integer('salary_low')->nullable();
            $t->integer('salary_high')->nullable();
            $t->longText('job_embedding')->nullable(); // JSON float[] (opsional)
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('jobs'); }
};
