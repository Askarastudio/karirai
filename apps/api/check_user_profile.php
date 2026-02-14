<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

$userId = 4;

echo "👤 Checking User ID: {$userId}\n\n";

$user = DB::table('users')->where('id', $userId)->first();

if (!$user) {
    echo "❌ User not found\n";
    exit(1);
}

echo "User Info:\n";
echo "  Name: {$user->name}\n";
echo "  Email: {$user->email}\n";
echo "  Has Assessment: " . ($user->has_assessment ?? 'null') . "\n";
echo "  Latest Profile ID: " . ($user->latest_profile_id ?? 'null') . "\n\n";

// Get all profiles for this user
$profiles = DB::table('profiles')
    ->where('user_id', $userId)
    ->orderBy('id', 'desc')
    ->get();

echo "Profiles for this user: " . $profiles->count() . "\n\n";

foreach ($profiles as $profile) {
    $matchCount = DB::table('matches')->where('profile_id', $profile->id)->count();
    echo "Profile ID: {$profile->id} | Matches: {$matchCount} | Created: {$profile->created_at}\n";
}

// Get latest profile
$latestProfile = $profiles->first();
if ($latestProfile) {
    echo "\n✓ Latest Profile ID: {$latestProfile->id}\n";
    $matchCount = DB::table('matches')->where('profile_id', $latestProfile->id)->count();
    echo "✓ Matches for latest profile: {$matchCount}\n";
}

