<?php

/**
 * Test script untuk registrasi user dengan nama yang mengandung HTML tags
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

echo "🧪 Testing user registration with HTML tags in name...\n\n";

// Test data dengan HTML tags
$testCases = [
    '<p>Test User</p>',
    '<div>Another Test</div>',
    '<b>Bold Name</b>',
    'Normal Name',
    '  Spaced Name  ',
];

foreach ($testCases as $index => $testName) {
    $email = "test{$index}@test.com";
    
    // Delete if exists
    DB::table('users')->where('email', $email)->delete();
    
    // Simulate what AuthController does
    $cleanName = strip_tags(trim($testName));
    
    echo "Test Case " . ($index + 1) . ":\n";
    echo "  Input:  '{$testName}'\n";
    echo "  Output: '{$cleanName}'\n";
    echo "  Email:  {$email}\n";
    
    // Create user
    $user = User::create([
        'name' => $cleanName,
        'email' => $email,
        'password' => Hash::make('password123'),
        'is_premium' => false,
        'is_admin' => false,
    ]);
    
    echo "  ✓ User created with ID: {$user->id}\n";
    echo "  ✓ Name in DB: '{$user->name}'\n\n";
}

echo "✅ All test cases completed!\n\n";

// Cleanup
echo "🧹 Cleaning up test users...\n";
for ($i = 0; $i < count($testCases); $i++) {
    DB::table('users')->where('email', "test{$i}@test.com")->delete();
}
echo "✅ Cleanup complete!\n";

