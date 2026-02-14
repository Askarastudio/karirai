<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LicenseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LicenseController extends Controller
{
    protected $licenseService;

    public function __construct(LicenseService $licenseService)
    {
        $this->licenseService = $licenseService;
    }

    /**
     * Generate a license for a user (Admin only)
     */
    public function generate(Request $request, $userId)
    {
        $validator = Validator::make(['user_id' => $userId], [
            'user_id' => 'required|integer|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'User not found',
                'errors' => $validator->errors(),
            ], 404);
        }

        $user = User::findOrFail($userId);

        // Check if user is already premium
        if ($user->is_premium) {
            return response()->json([
                'message' => 'User is already a premium member',
            ], 422);
        }

        try {
            // Get the authenticated admin user
            $admin = Auth::user();

            // Create license
            $license = $this->licenseService->createLicense($userId, $admin->id);

            // Send email
            $this->licenseService->sendLicenseEmail($user, $license->license_key);

            return response()->json([
                'message' => 'License generated and sent successfully',
                'license' => [
                    'id' => $license->id,
                    'license_key' => $license->license_key,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                    ],
                    'created_at' => $license->created_at,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to generate license',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Verify and activate a license (User endpoint)
     */
    public function verify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'license_key' => 'required|string',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $licenseKey = strtoupper(trim($request->license_key));
        $userId = $request->user_id;

        // Validate license
        $license = $this->licenseService->validateLicense($licenseKey, $userId);

        if (!$license) {
            return response()->json([
                'message' => 'Invalid license key or license already activated',
            ], 403);
        }

        try {
            // Activate license and upgrade user
            $this->licenseService->activateLicense($license);

            return response()->json([
                'message' => 'License activated successfully! You are now a premium member.',
                'user' => [
                    'id' => $license->user->id,
                    'name' => $license->user->name,
                    'email' => $license->user->email,
                    'is_premium' => true,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to activate license',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all licenses for a user
     */
    public function getUserLicenses($userId)
    {
        $validator = Validator::make(['user_id' => $userId], [
            'user_id' => 'required|integer|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'User not found',
                'errors' => $validator->errors(),
            ], 404);
        }

        $licenses = $this->licenseService->getUserLicenses($userId);

        return response()->json([
            'licenses' => $licenses->map(function ($license) {
                return [
                    'id' => $license->id,
                    'license_key' => $license->license_key,
                    'is_activated' => $license->is_activated,
                    'activated_at' => $license->activated_at,
                    'expires_at' => $license->expires_at,
                    'generated_by' => [
                        'id' => $license->generator->id,
                        'name' => $license->generator->name,
                    ],
                    'created_at' => $license->created_at,
                ];
            }),
        ], 200);
    }
}
