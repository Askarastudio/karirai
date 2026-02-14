<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\MatchController;
use App\Http\Controllers\Api\RecommendationController;
use App\Http\Controllers\Api\PdfController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AssessmentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\LicenseController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\UserController;

Route::get('/v1/ping', fn() => response()->json(['ok' => true, 'ts' => now()]));

Route::prefix('v1')->group(function () {
    // User Authentication
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);
    });
    
    // Profile
    Route::post('/profile/build', [ProfileController::class, 'build']);
    Route::get('/profile/{profile}', [ProfileController::class, 'show'])->whereNumber('profile');
    Route::get('/profiles/user/{userId}/latest', [ProfileController::class, 'latest'])->whereNumber('userId');
    Route::delete('/profile/{profile}', [ProfileController::class, 'destroy'])->whereNumber('profile')->middleware('auth:sanctum');

    // Match / Rekomendasi
    Route::get('/match/top/{profile}', [MatchController::class, 'top'])->whereNumber('profile');
    Route::post('/recommendation/{match}', [RecommendationController::class, 'generate'])->whereNumber('match');
    Route::get('/recommendation/{match}',  [RecommendationController::class, 'show'])->whereNumber('match');

    // Karier & Plan
    Route::get('/careers/{id}/roadmap', [RecommendationController::class,'roadmap'])->whereNumber('id');
    Route::post('/plan', [RecommendationController::class,'plan']);
    
    // PDF Download
    Route::get('/pdf/download/{profile}', [PdfController::class, 'download'])->whereNumber('profile');
    
    // License Verification (Public endpoint for users)
    Route::post('/license/verify', [LicenseController::class, 'verify']);
    
    // Admin routes
    Route::prefix('admin')->group(function () {
        // Authentication
        Route::post('/login', [AdminAuthController::class, 'login']);
        
        // Protected admin routes (requires authentication and admin role)
        Route::middleware(['auth:sanctum', 'admin.auth'])->group(function () {
            Route::post('/logout', [AdminAuthController::class, 'logout']);
            
            // Dashboard
            Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
            
            // Jobs Management
            Route::get('/jobs', [JobController::class, 'index']);
            Route::post('/jobs', [JobController::class, 'store']);
            Route::get('/jobs/{job}', [JobController::class, 'show']);
            Route::put('/jobs/{job}', [JobController::class, 'update']);
            Route::delete('/jobs/{job}', [JobController::class, 'destroy']);
            Route::post('/jobs/recommend', [JobController::class, 'createManualRecommendation']);
            
            // Skills Management
            Route::get('/skills', [SkillController::class, 'index']);
            Route::post('/skills', [SkillController::class, 'store']);
            Route::get('/skills/{skill}', [SkillController::class, 'show']);
            Route::put('/skills/{skill}', [SkillController::class, 'update']);
            Route::delete('/skills/{skill}', [SkillController::class, 'destroy']);
            Route::post('/skills/{skill}/attach-jobs', [SkillController::class, 'attachJobs']);
            
            // User Management
            Route::get('/users', [UserController::class, 'index']);
            Route::get('/users/{user}', [UserController::class, 'show']);
            Route::put('/users/{user}/toggle-premium', [UserController::class, 'togglePremium']);
            
            // Deleted Profiles Management
            Route::get('/profiles/deleted', [UserController::class, 'deletedProfiles']);
            Route::post('/profiles/{id}/restore', [UserController::class, 'restoreProfile']);
            
            // Assessments Management
            Route::get('/assessments', [AssessmentController::class, 'index']);
            Route::get('/assessments/{id}', [AssessmentController::class, 'show']);
            
            // License Management
            Route::post('/users/{user}/generate-license', [LicenseController::class, 'generate']);
            Route::get('/users/{user}/licenses', [LicenseController::class, 'getUserLicenses']);
        });
    });
});


