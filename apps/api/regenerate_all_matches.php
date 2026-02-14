<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

echo "🔄 Regenerating matches for all profiles...\n\n";

// Get all profiles with embeddings
$profiles = \Illuminate\Support\Facades\DB::table('profiles')
    ->whereNotNull('embedding')
    ->where('embedding', '!=', '[]')
    ->get();

echo "Found " . $profiles->count() . " profiles with embeddings\n\n";

$aiClient = app(\App\Services\AiClient::class);

foreach ($profiles as $profile) {
    echo "Profile ID: {$profile->id} (User ID: {$profile->user_id})\n";
    
    // Delete existing matches
    $deleted = \Illuminate\Support\Facades\DB::table('matches')
        ->where('profile_id', $profile->id)
        ->delete();
    echo "  ✓ Deleted {$deleted} old matches\n";
    
    // Get embedding
    $vector = json_decode($profile->embedding, true);
    if (empty($vector)) {
        echo "  ⚠️  No embedding, skipping\n\n";
        continue;
    }
    
    try {
        // Generate matches
        $results = $aiClient->match($vector, 10);
        echo "  ✓ AI returned " . count($results) . " matches\n";
        
        // Save matches
        $saved = 0;
        foreach ($results as $r) {
            \App\Models\JobMatch::create([
                'profile_id' => $profile->id,
                'job_id'     => $r['job_id'],
                'score'      => $r['score'],
                'gap_skills' => $r['gaps'] ?? [],
            ]);
            $saved++;
        }
        echo "  ✓ Saved {$saved} matches\n\n";
        
    } catch (\Exception $e) {
        echo "  ❌ Error: " . $e->getMessage() . "\n\n";
    }
}

echo "✅ Done!\n";

