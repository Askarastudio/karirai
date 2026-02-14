<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\JobMatch;
use App\Models\Profile;
use Illuminate\Support\Facades\DB;

echo "=== CLEANING DUPLICATE JOB MATCHES ===\n\n";

// Get all profiles
$profiles = Profile::all();

echo "Found " . $profiles->count() . " profiles\n\n";

$totalDeleted = 0;

foreach ($profiles as $profile) {
    echo "Profile ID: {$profile->id}\n";
    
    // Get all matches for this profile
    $matches = JobMatch::where('profile_id', $profile->id)
        ->orderBy('score', 'desc')
        ->orderBy('id', 'asc') // Keep the oldest match for each job_id
        ->get();
    
    if ($matches->count() === 0) {
        echo "  No matches\n\n";
        continue;
    }
    
    echo "  Total matches: " . $matches->count() . "\n";
    
    // Group by job_id
    $grouped = $matches->groupBy('job_id');
    
    $duplicatesFound = 0;
    $duplicatesDeleted = 0;
    
    foreach ($grouped as $jobId => $group) {
        if ($group->count() > 1) {
            $duplicatesFound += $group->count() - 1;
            
            // Keep the first one (highest score, oldest ID), delete the rest
            $toKeep = $group->first();
            $toDelete = $group->slice(1);
            
            foreach ($toDelete as $match) {
                echo "  Deleting duplicate: Match ID {$match->id}, Job ID {$jobId}, Score {$match->score}\n";
                $match->delete();
                $duplicatesDeleted++;
            }
        }
    }
    
    if ($duplicatesFound > 0) {
        echo "  ✅ Deleted {$duplicatesDeleted} duplicates\n";
        $totalDeleted += $duplicatesDeleted;
    } else {
        echo "  ✅ No duplicates found\n";
    }
    
    echo "\n";
}

echo "=== SUMMARY ===\n";
echo "Total duplicates deleted: {$totalDeleted}\n";
echo "\n=== DONE ===\n";
