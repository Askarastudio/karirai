<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$profileId = 11;

$profile = DB::table('profiles')->where('id', $profileId)->first();

if (!$profile) {
    echo "Profile $profileId not found\n";
    exit(1);
}

echo "Profile $profileId:\n";
echo "  Created: " . $profile->created_at . "\n";
echo "  Embedding length: " . strlen($profile->embedding) . "\n";
echo "  Has embedding: " . (strlen($profile->embedding) > 10 ? 'YES' : 'NO') . "\n";
echo "  Interests: " . ($profile->interests ?? 'none') . "\n";

if (strlen($profile->embedding) > 10) {
    $vector = json_decode($profile->embedding, true);
    echo "  Vector count: " . count($vector) . "\n";
    echo "  Vector empty: " . (empty($vector) ? 'YES' : 'NO') . "\n";
}

$matches = DB::table('matches')->where('profile_id', $profileId)->count();
echo "\nMatches in database: " . $matches . "\n";
