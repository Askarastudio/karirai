<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Profile;
use App\Models\Recommendation;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function stats()
    {
        // Calculate total users count
        $totalUsers = User::count();

        // Calculate total jobs count
        $totalJobs = Job::count();

        // Calculate total assessments count (profiles created)
        $totalAssessments = Profile::count();

        // Calculate active premium users count
        $activePremiumUsers = User::where('is_premium', true)->count();

        // Calculate total skills count
        $totalSkills = Skill::count();

        // Get user registration chart data (last 30 days)
        $userRegistrations = User::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'count' => $item->count,
                ];
            });

        // Get top 10 recommended jobs data
        $topJobs = DB::table('matches')
            ->join('jobs', 'matches.job_id', '=', 'jobs.id')
            ->select('jobs.id', 'jobs.title', DB::raw('COUNT(*) as recommendation_count'))
            ->groupBy('jobs.id', 'jobs.title')
            ->orderBy('recommendation_count', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'count' => $item->recommendation_count,
                ];
            });

        // Get premium vs regular user distribution
        $premiumDistribution = [
            'premium' => User::where('is_premium', true)->count(),
            'regular' => User::where('is_premium', false)->count(),
        ];

        return response()->json([
            'totalUsers' => $totalUsers,
            'totalJobs' => $totalJobs,
            'totalSkills' => $totalSkills,
            'totalAssessments' => $totalAssessments,
            'premiumUsers' => $activePremiumUsers,
            'registrationData' => $userRegistrations,
            'topJobs' => $topJobs,
            'premiumDistribution' => $premiumDistribution,
        ], 200);
    }
}
