<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Services\AiClient;
use Illuminate\Http\Request;

class ProfileController extends Controller
{

    public function build(Request $req, AiClient $ai)
    {
        $data = $req->validate([
            'ocean' => 'required|array',
            'interests' => 'nullable|string',
            'free_text' => 'nullable|string',
            'user_id' => 'nullable|integer|exists:users,id',
        ]);

        $text = trim(($data['interests'] ?? '') . ' ' . ($data['free_text'] ?? ''));

        // ⬇️ Tahan-aman kalau AI down: jangan lempar 500
        $skills = [];
        $vec = [];
        try {
            if ($text !== '') {
                $skills = $ai->skills($text);
                $vec = $ai->embed($text);
            }
        } catch (\Throwable $e) {
            // log agar bisa dilihat di storage/logs/laravel.log
            \Log::warning('AI service error on buildProfile: '.$e->getMessage());
        }

        // Use authenticated user ID if available, otherwise use provided user_id
        $userId = auth()->id() ?? $data['user_id'] ?? null;

        $profile = Profile::create([
            'user_id' => $userId,
            'ocean' => $data['ocean'],
            'interests' => $data['interests'] ?? null,
            'extracted_skills' => $skills ?: [],
            'embedding' => $vec ? json_encode($vec) : json_encode([]),
        ]);

        return response()->json(['profile' => $profile], 201);
    }

    public function show($id)
    {
        $profile = Profile::find($id);
        
        if (!$profile || $profile->trashed()) {
            return response()->json([
                'message' => 'Profile not found',
            ], 404);
        }
        
        return response()->json(['profile' => $profile]);
    }

    /**
     * Get latest profile for a user
     */
    public function latest($userId)
    {
        $profile = Profile::where('user_id', $userId)
            ->orderBy('id', 'desc')
            ->first();
        
        if (!$profile) {
            return response()->json([
                'message' => 'No profile found for this user',
            ], 404);
        }
        
        return response()->json(['profile' => $profile]);
    }

    /**
     * Soft delete a profile and cascade to related records
     */
    public function destroy($id)
    {
        $profile = Profile::findOrFail($id);
        
        // Check if user owns this profile
        if ($profile->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized to delete this profile.',
            ], 403);
        }

        // Soft delete the profile (cascade will be handled by database/model events)
        $profile->delete();

        // Soft delete related matches
        $profile->matches()->delete();

        return response()->json([
            'message' => 'Profile and related data deleted successfully.',
        ], 200);
    }
}
