<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobMatch;
use App\Models\Profile;
use App\Models\Job;
use App\Services\AiClient;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function top($profileId, Request $req, AiClient $ai)
    {
        $profile = Profile::findOrFail($profileId);
        
        // Get and sanitize top_k parameter
        $topKRaw = $req->get('top_k', 10);
        
        // Remove HTML tags if present
        if (is_string($topKRaw)) {
            $topKRaw = strip_tags(trim($topKRaw));
        }
        
        $topK = (int)($topKRaw);
        
        // Ensure topK is at least 1 and at most 50
        $topK = max(1, min($topK, 50));
        
        // Check if matches already exist
        \Log::info('Fetching matches', ['profile_id' => $profileId, 'top_k' => $topK]);
        
        // Get ALL matches first (no limit) so we can deduplicate properly
        $existingMatches = JobMatch::where('profile_id', $profile->id)
            ->orderBy('score', 'desc')
            ->get();
        
        \Log::info('Query result', [
            'profile_id' => $profileId,
            'count' => $existingMatches->count(),
            'top_k' => $topK,
            'first_match_id' => $existingMatches->first()?->id ?? 'none'
        ]);
        
        if ($existingMatches->count() > 0) {
            \Log::info('Returning existing matches', ['profile_id' => $profileId, 'count' => $existingMatches->count()]);
            $payload = $existingMatches->all();
        } else {
            // Generate new matches
            $vector = json_decode($profile->embedding ?? '[]', true);

            if (empty($vector)) {
                return response()->json(['message' => 'Profile has no embedding'], 422);
            }

            $results = $ai->match($vector, $topK); // [{job_id, score, gaps?}]

            $payload = [];
            foreach ($results as $r) {
                // Skip if job doesn't exist in database
                if (!Job::find($r['job_id'])) {
                    \Log::warning('Job not found in database', ['job_id' => $r['job_id']]);
                    continue;
                }
                
                $payload[] = JobMatch::create([
                    'profile_id' => $profile->id,
                    'job_id'     => $r['job_id'],
                    'score'      => $r['score'],
                    'gap_skills' => $r['gaps'] ?? [],
                ]);
            }
        }

        // Join dengan detail job untuk UI
        $withJobs = collect($payload)->map(function ($m) {
            $job = Job::find($m->job_id);
            return [
                'id' => $m->id,
                'score' => $m->score,
                'gap_skills' => $m->gap_skills,
                'job' => $job,
                'job_id' => $m->job_id, // Keep job_id for deduplication
            ];
        });

        \Log::info('Before deduplication', [
            'profile_id' => $profileId,
            'withJobs_count' => $withJobs->count(),
            'job_ids' => $withJobs->pluck('job_id')->toArray(),
        ]);

        // Remove duplicates - keep only highest score for each job_id
        $uniqueJobs = $withJobs->groupBy('job_id')->map(function ($group) {
            // Return the match with highest score for this job_id
            return $group->sortByDesc('score')->first();
        })->values();

        \Log::info('After deduplication', [
            'profile_id' => $profileId,
            'uniqueJobs_count' => $uniqueJobs->count(),
            'unique_job_ids' => $uniqueJobs->pluck('job_id')->toArray(),
        ]);

        // Limit to topK after deduplication
        $finalMatches = $uniqueJobs->take($topK);

        \Log::info('After take limit', [
            'profile_id' => $profileId,
            'topK' => $topK,
            'finalMatches_count' => $finalMatches->count(),
            'final_job_ids' => $finalMatches->pluck('job_id')->toArray(),
        ]);

        $result = ['matches' => $finalMatches];
        \Log::info('MatchController returning', [
            'profile_id' => $profileId,
            'matches_count' => count($result['matches']),
            'payload_count' => count($payload),
            'after_dedup' => $uniqueJobs->count(),
        ]);
        
        return response()->json($result);
    }
}
