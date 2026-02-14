<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    /**
     * Display a listing of assessments with pagination and search
     */
    public function index(Request $request)
    {
        $query = Profile::with(['user', 'matches.job'])
            ->whereNotNull('user_id'); // Only get profiles with users

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by user_id if provided
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        // Pagination
        $perPage = $request->get('per_page', 10);
        $assessments = $query->orderBy('created_at', 'desc')->paginate($perPage);

        // Transform the data to include summary information
        $assessments->getCollection()->transform(function ($profile) {
            return [
                'id' => $profile->id,
                'user' => [
                    'id' => $profile->user->id,
                    'name' => $profile->user->name,
                    'email' => $profile->user->email,
                    'is_premium' => $profile->user->is_premium,
                ],
                'matches_count' => $profile->matches->count(),
                'created_at' => $profile->created_at,
                'updated_at' => $profile->updated_at,
            ];
        });

        return response()->json($assessments, 200);
    }

    /**
     * Display the specified assessment with full details
     */
    public function show($id)
    {
        $profile = Profile::with([
            'user',
            'matches' => function ($query) {
                $query->orderBy('score', 'desc');
            },
            'matches.job',
            'matches.recommendation'
        ])->findOrFail($id);

        return response()->json([
            'id' => $profile->id,
            'user' => [
                'id' => $profile->user->id,
                'name' => $profile->user->name,
                'email' => $profile->user->email,
                'is_premium' => $profile->user->is_premium,
            ],
            'profile' => [
                'ocean' => $profile->ocean,
                'interests' => $profile->interests,
                'extracted_skills' => $profile->extracted_skills,
            ],
            'matches' => $profile->matches->map(function ($match) {
                return [
                    'id' => $match->id,
                    'job' => [
                        'id' => $match->job->id,
                        'title' => $match->job->title,
                        'family' => $match->job->family,
                        'summary' => $match->job->summary,
                    ],
                    'score' => $match->score,
                    'gap_skills' => $match->gap_skills,
                    'has_recommendation' => $match->recommendation !== null,
                    'recommendation' => $match->recommendation ? [
                        'id' => $match->recommendation->id,
                        'summary' => $match->recommendation->summary,
                        'is_manual' => $match->recommendation->is_manual,
                    ] : null,
                ];
            }),
            'created_at' => $profile->created_at,
            'updated_at' => $profile->updated_at,
        ], 200);
    }
}
