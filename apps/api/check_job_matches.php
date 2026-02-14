<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\JobMatch;
use App\Models\Profile;
use App\Models\Job;

echo "=== CHECKING JOB MATCHES ===\n\n";

// Get the latest profile
$latestProfile = Profile::orderBy('id', 'desc')->first();

if (!$latestProfile) {
    echo "❌ No profiles found in database\n";
    exit;
}

echo "Latest Profile ID: {$latestProfile->id}\n";
echo "User ID: {$latestProfile->user_id}\n\n";

// Check job matches for this profile
$matches = JobMatch::where('profile_id', $latestProfile->id)
    ->orderBy('score', 'desc')
    ->get();

echo "Total Job Matches: " . $matches->count() . "\n\n";

if ($matches->count() === 0) {
    echo "❌ No job matches found for this profile\n";
    echo "   This means matches need to be generated\n";
    exit;
}

echo "Job Matches:\n";
echo str_repeat("-", 80) . "\n";

foreach ($matches as $idx => $match) {
    $job = Job::find($match->job_id);
    $jobName = $job ? $job->name : "Job not found (ID: {$match->job_id})";
    
    echo sprintf(
        "%2d. Match ID: %-5d | Job ID: %-5d | Score: %.4f | %s\n",
        $idx + 1,
        $match->id,
        $match->job_id,
        $match->score,
        $jobName
    );
}

echo str_repeat("-", 80) . "\n";

// Check for duplicate job_ids
$jobIds = $matches->pluck('job_id')->toArray();
$uniqueJobIds = array_unique($jobIds);

if (count($jobIds) !== count($uniqueJobIds)) {
    echo "\n⚠️  WARNING: Duplicate job_ids found!\n";
    $duplicates = array_diff_assoc($jobIds, $uniqueJobIds);
    echo "Duplicate job_ids: " . implode(', ', array_unique($duplicates)) . "\n";
} else {
    echo "\n✅ No duplicate job_ids\n";
}

// Check if all jobs exist in database
echo "\nChecking if all jobs exist in database:\n";
$missingJobs = [];
foreach ($matches as $match) {
    if (!Job::find($match->job_id)) {
        $missingJobs[] = $match->job_id;
    }
}

if (count($missingJobs) > 0) {
    echo "❌ Missing jobs: " . implode(', ', $missingJobs) . "\n";
} else {
    echo "✅ All jobs exist in database\n";
}

echo "\n=== END ===\n";
