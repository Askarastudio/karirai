<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MatchResult;
use App\Models\Recommendation;
use App\Models\Job;
use App\Services\GptService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class RecommendationController extends Controller
{
    // GET /api/v1/recommendation/{match}
    public function show($id)
    {
        $match = MatchResult::findOrFail($id);
        $rec = $match->recommendation;
        if (!$rec) {
            return response()->json(['message' => 'Recommendation not found'], 404);
        }
        return response()->json(['recommendation' => $rec], 200);
    }

    // POST /api/v1/recommendation/{match}
    public function generate(Request $req, $id, GptService $gptService)
    {
        $match = MatchResult::with(['profile.user', 'job'])->findOrFail($id);
        
        // Kalau sudah ada, langsung return
        if ($match->recommendation) {
            return response()->json(['recommendation' => $match->recommendation], 200);
        }

        // Get user from profile
        $profile = $match->profile;
        $user = $profile ? $profile->user : null;

        // Check if user is premium
        $isPremium = $user && $user->is_premium;

        // Template rencana belajar 4 minggu
        $plan = [
            ['week' => 1, 'focus' => 'Fundamental', 'tasks' => ['Pelajari dasar domain pekerjaan', 'Baca 3 artikel inti']],
            ['week' => 2, 'focus' => 'Tools', 'tasks' => ['Install & kuasai tools utama', 'Kerjakan 2 mini-exercise']],
            ['week' => 3, 'focus' => 'Project', 'tasks' => ['Buat mini-project portofolio', 'Peer review/feedback']],
            ['week' => 4, 'focus' => 'Portfolio', 'tasks' => ['Rapikan CV + LinkedIn', 'Publish project di Github']],
        ];

        // Enrich dari job->roadmap kalau ada
        $skills = [];
        $steps = [];
        if ($match->job) {
            $roadmap = $match->job->roadmap ?? [];
            $skills = Arr::wrap($roadmap['skills'] ?? []);
            $steps  = Arr::wrap($roadmap['steps'] ?? []);
            if ($skills) {
                $plan[1]['tasks'][] = 'Dalami skill: ' . implode(', ', array_slice($skills, 0, 3));
            }
            if ($steps) {
                $plan[2]['tasks'][] = $steps[0] ?? null;
                $plan[3]['tasks'][] = $steps[1] ?? null;
                $plan[2]['tasks'] = array_values(array_filter($plan[2]['tasks']));
                $plan[3]['tasks'] = array_values(array_filter($plan[3]['tasks']));
            }
        }

        // Generate narasi - use GPT for premium users, template for regular users
        $narasi = null;
        if ($isPremium && $profile && $match->job) {
            try {
                $gapSkills = $match->gap_skills;
                if (is_string($gapSkills)) {
                    $gapSkills = json_decode($gapSkills, true) ?? [];
                }
                
                $narasi = $gptService->generateNarasi(
                    $profile->ocean ?? [],
                    [
                        'title' => $match->job->title,
                        'summary' => $match->job->summary,
                    ],
                    $gapSkills ?? []
                );
            } catch (\Exception $e) {
                \Log::error('GPT narasi generation failed: ' . $e->getMessage());
                // Fall back to template
                $narasi = null;
            }
        }

        try {
            // Ensure gap_skills is array for meta
            $gapSkillsForMeta = $match->gap_skills;
            if (is_string($gapSkillsForMeta)) {
                $gapSkillsForMeta = json_decode($gapSkillsForMeta, true) ?? [];
            }

            $rec = Recommendation::create([
                'match_id'   => $match->id,
                'summary'    => $narasi ?? 'Rencana belajar personal 4 minggu (versi dasar).',
                'study_plan' => $plan,
                'meta'       => [
                    'source'     => $isPremium ? 'gpt-generator' : 'basic-generator',
                    'job_id'     => $match->job_id,
                    'gap_skills' => $gapSkillsForMeta,
                    'is_premium' => $isPremium,
                ],
            ]);
            return response()->json(['recommendation' => $rec], 201);
        } catch (\Throwable $e) {
            \Log::error('Recommendation generate failed: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Failed to generate recommendation', 'error' => $e->getMessage()], 500);
        }
    }

    // ✅ GET /api/v1/careers/{id}/roadmap
    public function roadmap(int $id)
    {
        $job = Job::find($id);
        if (!$job) {
            return response()->json(['message' => 'Job not found'], 404);
        }

        $roadmap = $job->roadmap ?? [
            'skills' => ['Problem Solving', 'Teamwork', 'Communication'],
            'steps'  => [
                'Pelajari dasar industri terkait',
                'Kuasai tools utama',
                'Bangun mini-project',
                'Perbaiki CV/LinkedIn dan publikasikan portfolio'
            ],
        ];

        return response()->json([
            'id'      => $job->id,
            'name'    => $job->name,
            'family'  => $job->family,
            'roadmap' => $roadmap,
        ]);
    }

    // ✅ POST /api/v1/plan
    public function plan(Request $req)
    {
        $data = $req->validate([
            'user_id'   => 'required|integer',
            'career_id' => 'required|integer',
            'notes'     => 'nullable|string',
        ]);

        // Simulasi: log/return saja untuk sekarang
        \Log::info('Plan submitted', $data);
        return response()->json([
            'message' => 'Plan saved (simulated)',
            'data' => $data,
        ], 201);
    }
}
