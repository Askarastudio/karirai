<?php

/**
 * Script untuk membersihkan nama user dari HTML tags
 * Jalankan dengan: php clean_user_names.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🧹 Cleaning user names from HTML tags...\n\n";

// Get all users with HTML tags in their names
$users = DB::table('users')
    ->where('name', 'like', '%<%')
    ->orWhere('name', 'like', '%>%')
    ->get();

if ($users->isEmpty()) {
    echo "✅ No users found with HTML tags in their names.\n";
    exit(0);
}

echo "Found " . $users->count() . " users with HTML tags:\n\n";

$updated = 0;
foreach ($users as $user) {
    $oldName = $user->name;
    $cleanName = strip_tags(trim($oldName));
    
    if ($oldName !== $cleanName) {
        DB::table('users')
            ->where('id', $user->id)
            ->update(['name' => $cleanName]);
        
        echo "✓ User ID {$user->id}:\n";
        echo "  Before: {$oldName}\n";
        echo "  After:  {$cleanName}\n\n";
        
        $updated++;
    }
}

echo "\n✅ Cleaned {$updated} user names successfully!\n";

