<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('profiles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->json('ocean');                       // {O,C,E,A,N}
            $t->text('interests')->nullable();       // teks minat user
            $t->json('extracted_skills')->nullable();
            $t->longText('embedding')->nullable();   // JSON float[]
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('profiles'); }
};
