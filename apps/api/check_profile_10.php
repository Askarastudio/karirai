<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$profileId = 10;

$profile = DB::table('profiles')->where('id', $profileId)->first();

if (!$profile) {
    echo "Profile $profileId not found\n";
    exit(1);
}

echo "Profile $profileId:\n";
echo "  Created: " . $profile->created_at . "\n";
echo "  Has embedding: " . (strlen($profile->embedding) > 10 ? 'YES' : 'NO') . "\n";

$matches = DB::table('matches')
    ->where('profile_id', $profileId)
    ->join('jobs', 'matches.job_id', '=', 'jobs.id')
    ->select('jobs.title', 'matches.score', 'matches.id as match_id', 'matches.created_at')
    ->orderBy('matches.score', 'desc')
    ->get();

echo "\nMatches in database: " . count($matches) . "\n";

if (count($matches) > 0) {
    echo "\nTop matches:\n";
    foreach ($matches as $match) {
        echo "  - ID:" . $match->match_id . " " . $match->title . ": " . round($match->score * 100, 1) . "% (created: " . $match->created_at . ")\n";
    }
} else {
    echo "\n⚠️  No matches in database!\n";
    echo "Calling API to create matches...\n";
    
    $ch = curl_init("http://localhost:8000/api/v1/match/top/$profileId");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "API Response: HTTP $httpCode\n";
    if ($httpCode === 200) {
        $data = json_decode($response, true);
        echo "Created " . count($data['matches'] ?? []) . " matches\n";
    } else {
        echo "Error: $response\n";
    }
}
