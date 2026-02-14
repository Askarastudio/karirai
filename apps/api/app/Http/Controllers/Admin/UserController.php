<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MatchResult;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of users with search and filters
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by premium status
        if ($request->has('premium_status') && $request->premium_status !== null) {
            $query->where('is_premium', $request->premium_status);
        }

        // Pagination
        $perPage = $request->get('per_page', 10);
        $users = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json($users, 200);
    }

    /**
     * Display the specified user with assessment history
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        
        // Load relationships
        $user->load([
            'profiles' => function ($query) {
                $query->orderBy('created_at', 'desc');
            },
            'profiles.matches.job',
        ]);

        return response()->json($user, 200);
    }

    /**
     * Toggle premium status for a user
     */
    public function togglePremium(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validated = $request->validate([
            'is_premium' => 'required|boolean',
        ]);

        $user->update(['is_premium' => $validated['is_premium']]);
        $user->refresh();

        return response()->json([
            'message' => 'Premium status updated successfully',
            'user' => $user,
        ], 200);
    }

    /**
     * Get deleted profiles
     */
    public function deletedProfiles()
    {
        $deletedProfiles = Profile::onlyTrashed()
            ->with('user')
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return response()->json($deletedProfiles, 200);
    }

    /**
     * Restore a deleted profile
     */
    public function restoreProfile($id)
    {
        $profile = Profile::onlyTrashed()->findOrFail($id);
        $profile->restore();

        // Restore related matches
        MatchResult::onlyTrashed()
            ->where('profile_id', $profile->id)
            ->restore();

        return response()->json([
            'message' => 'Profile restored successfully',
            'profile' => $profile,
        ], 200);
    }
}
