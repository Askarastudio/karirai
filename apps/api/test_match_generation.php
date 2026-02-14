<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

// No use statements needed, will use fully qualified names

$profileId = 16;

echo "🧪 Testing match generation for Profile ID: {$profileId}\n\n";

// Get profile
$profile = \App\Models\Profile::find($profileId);
if (!$profile) {
    echo "❌ Profile not found\n";
    exit(1);
}

echo "✓ Profile found (User ID: {$profile->user_id})\n";

// Delete existing matches
$deleted = \App\Models\JobMatch::where('profile_id', $profileId)->delete();
echo "✓ Deleted {$deleted} existing matches\n\n";

// Get embedding
$vector = json_decode($profile->embedding ?? '[]', true);
if (empty($vector)) {
    echo "❌ Profile has no embedding\n";
    exit(1);
}

echo "✓ Profile has embedding (vector length: " . count($vector) . ")\n\n";

// Call AI service
echo "📡 Calling AI service to generate matches...\n";
$aiClient = app(\App\Services\AiClient::class);

try {
    $results = $aiClient->match($vector, 10);
    echo "✓ AI service returned " . count($results) . " results\n\n";
    
    // Save matches
    echo "💾 Saving matches to database...\n";
    $saved = 0;
    foreach ($results as $r) {
        $match = \App\Models\JobMatch::create([
            'profile_id' => $profileId,
            'job_id'     => $r['job_id'],
            'score'      => $r['score'],
            'gap_skills' => $r['gaps'] ?? [],
        ]);
        $saved++;
        $score = number_format($r['score'] * 100, 2);
        echo "  ✓ Saved match #{$saved}: Job ID {$r['job_id']} | Score: {$score}%\n";
    }
    
    echo "\n✅ Successfully generated and saved {$saved} matches!\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}

