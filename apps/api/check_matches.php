<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "📊 Checking matches in database:\n\n";

// Get all profiles
$profiles = DB::table('profiles')->select('id', 'user_id')->get();

if ($profiles->isEmpty()) {
    echo "No profiles found.\n";
    exit(0);
}

foreach ($profiles as $profile) {
    $matches = DB::table('matches')
        ->where('profile_id', $profile->id)
        ->orderBy('score', 'desc')
        ->get();
    
    echo "Profile ID: {$profile->id} (User ID: {$profile->user_id})\n";
    echo "Matches count: " . $matches->count() . "\n";
    
    if ($matches->count() > 0) {
        echo "Top matches:\n";
        foreach ($matches->take(10) as $match) {
            $job = DB::table('jobs')->where('id', $match->job_id)->first();
            $score = number_format($match->score * 100, 2);
            echo "  - Job ID: {$match->job_id} | {$job->title} | Score: {$score}%\n";
        }
    } else {
        echo "  ⚠️  No matches found for this profile\n";
    }
    echo "\n";
}

