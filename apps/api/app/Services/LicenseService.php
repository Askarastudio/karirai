<?php

namespace App\Services;

use App\Models\License;
use App\Models\User;
use App\Mail\LicenseMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class LicenseService
{
    /**
     * Generate a cryptographically secure license key
     * Format: XXXX-XXXX-XXXX-XXXX (16 chars + 3 hyphens)
     * Character set: A-Z, 2-9 (excluding 0, O, I, 1 for clarity)
     */
    public function generateLicenseKey(): string
    {
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $segments = [];
        
        for ($i = 0; $i < 4; $i++) {
            $segment = '';
            for ($j = 0; $j < 4; $j++) {
                $randomIndex = random_int(0, strlen($characters) - 1);
                $segment .= $characters[$randomIndex];
            }
            $segments[] = $segment;
        }
        
        return implode('-', $segments);
    }

    /**
     * Generate and store a license for a user
     */
    public function createLicense(int $userId, int $generatedBy, ?\DateTime $expiresAt = null): License
    {
        $licenseKey = $this->generateLicenseKey();
        
        // Ensure uniqueness
        while (License::where('license_key', $licenseKey)->exists()) {
            $licenseKey = $this->generateLicenseKey();
        }

        return License::create([
            'license_key' => $licenseKey,
            'user_id' => $userId,
            'generated_by' => $generatedBy,
            'is_activated' => false,
            'expires_at' => $expiresAt,
        ]);
    }

    /**
     * Send license email to user
     */
    public function sendLicenseEmail(User $user, string $licenseKey): void
    {
        Mail::to($user->email)->send(new LicenseMail($user, $licenseKey));
    }

    /**
     * Validate a license key for a specific user
     */
    public function validateLicense(string $licenseKey, int $userId): ?License
    {
        $license = License::where('license_key', $licenseKey)
            ->where('user_id', $userId)
            ->first();

        if (!$license) {
            return null;
        }

        if ($license->is_activated) {
            return null;
        }

        if ($license->isExpired()) {
            return null;
        }

        return $license;
    }

    /**
     * Activate a license and upgrade user to premium
     * Uses transaction to ensure atomicity
     */
    public function activateLicense(License $license): bool
    {
        return DB::transaction(function () use ($license) {
            // Mark license as activated
            $license->update([
                'is_activated' => true,
                'activated_at' => now(),
            ]);

            // Upgrade user to premium
            $user = $license->user;
            $user->update([
                'is_premium' => true,
            ]);

            return true;
        });
    }

    /**
     * Get all licenses for a user
     */
    public function getUserLicenses(int $userId)
    {
        return License::where('user_id', $userId)
            ->with('generator')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
