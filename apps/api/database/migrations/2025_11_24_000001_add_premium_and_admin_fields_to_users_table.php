<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_premium')->default(false)->after('password');
            $table->boolean('is_admin')->default(false)->after('is_premium');
            $table->string('theme_preference', 10)->default('system')->after('is_admin');
            $table->string('language_preference', 5)->default('id')->after('theme_preference');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_premium', 'is_admin', 'theme_preference', 'language_preference']);
        });
    }
};
