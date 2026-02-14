<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Services\PdfService;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    protected $pdfService;

    public function __construct(PdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    /**
     * Download PDF results for a profile
     */
    public function download($id)
    {
        // Find profile with user relationship
        $profile = Profile::with('user')->find($id);
        
        // Check if profile exists and is not deleted
        if (!$profile || $profile->trashed()) {
            return response()->json([
                'message' => 'Profile not found or has been deleted'
            ], 404);
        }

        // Generate and return PDF
        return $this->pdfService->generateResultsPdf($profile);
    }
}
