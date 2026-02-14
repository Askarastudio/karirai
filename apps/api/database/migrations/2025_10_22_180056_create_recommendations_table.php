<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('recommendations')) {
            // sudah ada → no-op
            return;
        }

        Schema::create('recommendations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('match_id')->constrained('matches')->cascadeOnDelete();
            $t->string('summary')->nullable();
            $t->json('study_plan');     // json
            $t->json('meta')->nullable();
            $t->timestamps();
            $t->unique('match_id');
        });
    }

    public function down(): void
    {
        // aman juga kalau tabel tidak ada
        Schema::dropIfExists('recommendations');
    }
};
