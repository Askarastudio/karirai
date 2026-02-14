<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\JobRequest;
use App\Models\Job;
use App\Models\MatchResult;
use App\Models\Profile;
use App\Models\Recommendation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JobController extends Controller
{
    /**
     * Display a listing of jobs with pagination and search
     */
    public function index(Request $request)
    {
        $query = Job::query();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('family', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 10);
        $jobs = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json($jobs, 200);
    }

    /**
     * Store a newly created job
     */
    public function store(JobRequest $request)
    {
        $job = Job::create($request->validated());

        return response()->json([
            'message' => 'Job created successfully',
            'job' => $job,
        ], 201);
    }

    /**
     * Display the specified job
     */
    public function show($id)
    {
        $job = Job::findOrFail($id);
        return response()->json($job, 200);
    }

    /**
     * Update the specified job
     */
    public function update(JobRequest $request, $id)
    {
        $job = Job::findOrFail($id);
        $job->update($request->validated());
        $job->refresh();

        return response()->json([
            'message' => 'Job updated successfully',
            'job' => $job,
        ], 200);
    }

    /**
     * Remove the specified job
     */
    public function destroy($id)
    {
        $job = Job::findOrFail($id);
        $job->delete();

        return response()->json([
            'message' => 'Job deleted successfully',
        ], 200);
    }

    /**
     * Create a manual recommendation for a user
     */
    public function createManualRecommendation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id',
            'job_id' => 'required|integer|exists:jobs,id',
            'profile_id' => 'nullable|integer|exists:profiles,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Verify user exists
        $user = User::find($request->user_id);
        if (!$user) {
            return response()->json([
                'message' => 'User not found',
            ], 404);
        }

        // Verify job exists
        $job = Job::find($request->job_id);
        if (!$job) {
            return response()->json([
                'message' => 'Job not found',
            ], 404);
        }

        // Get or create profile for user
        $profile = null;
        if ($request->profile_id) {
            $profile = Profile::where('id', $request->profile_id)
                ->where('user_id', $user->id)
                ->first();
        }
        
        if (!$profile) {
            // Get the latest profile for the user
            $profile = Profile::where('user_id', $user->id)
                ->latest()
                ->first();
        }

        if (!$profile) {
            return response()->json([
                'message' => 'User has no profile/assessment. Please complete assessment first.',
            ], 422);
        }

        // Create or get match result
        $match = MatchResult::firstOrCreate(
            [
                'profile_id' => $profile->id,
                'job_id' => $job->id,
            ],
            [
                'score' => 0.0,
                'gap_skills' => [],
            ]
        );

        // Create manual recommendation
        $recommendation = Recommendation::create([
            'match_id' => $match->id,
            'summary' => 'Manual recommendation created by admin',
            'study_plan' => [],
            'meta' => [
                'created_by' => 'admin',
                'created_at' => now()->toISOString(),
            ],
            'is_manual' => true,
        ]);

        return response()->json([
            'message' => 'Manual recommendation created successfully',
            'recommendation' => $recommendation->load('match.job', 'match.profile.user'),
        ], 201);
    }
}
