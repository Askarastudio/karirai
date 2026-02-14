<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('careers', function (Blueprint $t) {
      $t->id();
      $t->string('name');
      $t->string('family');           // ex: Information Technology, Data Science
      $t->text('description')->nullable();
      // vektor OCEAN target skala 0..1 (pakai 4 desimal)
      $t->decimal('o', 5, 4);
      $t->decimal('c', 5, 4);
      $t->decimal('e', 5, 4);
      $t->decimal('a', 5, 4);
      $t->decimal('n', 5, 4);
      // opsi roadmap ringkas (JSON)
      $t->json('roadmap')->nullable(); // {skills:[], steps:[]}
      $t->timestamps();
    });

    Schema::create('career_plans', function (Blueprint $t) {
      $t->id();
      $t->foreignId('user_id')->constrained()->cascadeOnDelete();
      $t->foreignId('career_id')->constrained('careers')->cascadeOnDelete();
      $t->enum('status',['planned','in_progress','done'])->default('planned');
      $t->json('notes')->nullable();
      $t->timestamps();
      $t->unique(['user_id','career_id']);
    });
  }
  public function down(): void {
    Schema::dropIfExists('career_plans');
    Schema::dropIfExists('careers');
  }
};
