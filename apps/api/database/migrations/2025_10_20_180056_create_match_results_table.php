<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('matches', function (Blueprint $t) {
            $t->id();
            $t->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $t->foreignId('job_id')->constrained('jobs')->cascadeOnDelete();
            $t->float('score');
            $t->json('gap_skills')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('matches'); }
};
