<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('job_skill', function (Blueprint $t) {
            $t->id();
            $t->foreignId('job_id')->constrained('jobs')->cascadeOnDelete();
            $t->foreignId('skill_id')->constrained('skills')->cascadeOnDelete();
            $t->float('weight')->default(1);
        });
    }
    public function down(): void {
        Schema::dropIfExists('job_skill');
    }
};
