<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    // Only alter if table exists
    if (Schema::hasTable('recommendations')) {
      Schema::table('recommendations', function (Blueprint $t) {
        $t->json('study_plan')->change();
        $t->json('meta')->nullable()->change();
      });
    }
  }
  public function down(): void {
    // Only alter if table exists
    if (Schema::hasTable('recommendations')) {
      Schema::table('recommendations', function (Blueprint $t) {
        $t->text('study_plan')->change();
        $t->text('meta')->nullable()->change();
      });
    }
  }
};