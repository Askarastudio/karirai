<?php

namespace App\Services;

use App\Models\Profile;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfService
{
    /**
     * Generate results PDF for a profile
     */
    public function generateResultsPdf(Profile $profile)
    {
        // Refresh profile to ensure all data is loaded
        $profile = Profile::with(['matches.job', 'matches.recommendation', 'user'])->find($profile->id);

        // Ensure user exists
        if (!$profile || !$profile->user) {
            throw new \Exception('Profile must have an associated user');
        }

        // Get top matches
        $matches = $profile->matches()->with(['job', 'recommendation'])->orderBy('score', 'desc')->limit(10)->get();

        $data = [
            'profile' => $profile,
            'matches' => $matches,
            'user' => $profile->user,
            'generated_at' => now(),
        ];

        $pdf = Pdf::loadView('pdf.results', $data);

        $filename = "karirai-results-{$profile->id}-" . now()->format('Y-m-d') . ".pdf";

        return $pdf->download($filename);
    }
}
