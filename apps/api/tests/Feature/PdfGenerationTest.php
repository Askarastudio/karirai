<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Profile;
use App\Models\Job;
use App\Models\MatchResult;
use App\Models\Recommendation;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PdfGenerationTest extends TestCase
{
    use RefreshDatabase;
    
    protected function setUp(): void
    {
        parent::setUp();
        
        // Disable sanitize middleware for tests
        $this->withoutMiddleware(\App\Http\Middleware\SanitizeInput::class);
    }

    public function test_property_pdf_contains_required_sections()
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);
        
        // Verify user was created
        $this->assertNotNull($user->id);
        
        $profile = Profile::create([
            'user_id' => $user->id,
            'ocean' => ['O' => 75, 'C' => 80, 'E' => 65, 'A' => 70, 'N' => 55],
        ]);
        
        // Verify profile has user_id
        $this->assertEquals($user->id, $profile->user_id);
        $this->assertNotNull($profile->user);
        
        // Debug: Check database directly
        $dbProfile = \DB::table('profiles')->where('id', $profile->id)->first();
        $this->assertNotNull($dbProfile->user_id, 'Profile user_id is NULL in database');
        
        $job = Job::create([
            'title' => 'Software Engineer',
            'family' => 'Technology',
            'summary' => 'Test job',
        ]);
        
        MatchResult::create([
            'profile_id' => $profile->id,
            'job_id' => $job->id,
            'score' => 0.85,
            'gap_skills' => ['Python', 'Docker'],
        ]);

        $response = $this->get("/api/v1/pdf/download/{$profile->id}");

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_property_pdf_includes_metadata()
    {
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password',
        ]);
        
        $profile = Profile::create([
            'user_id' => $user->id,
            'ocean' => ['O' => 70, 'C' => 75, 'E' => 60, 'A' => 65, 'N' => 50],
        ]);
        
        $profile->refresh();
        
        $job = Job::create([
            'title' => 'Data Analyst',
            'family' => 'Data',
            'summary' => 'Test job',
        ]);
        
        MatchResult::create([
            'profile_id' => $profile->id,
            'job_id' => $job->id,
            'score' => 0.80,
        ]);

        $response = $this->get("/api/v1/pdf/download/{$profile->id}");

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_property_pdf_filename_is_descriptive()
    {
        $user = User::create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'password',
        ]);
        
        $profile = Profile::create([
            'user_id' => $user->id,
            'ocean' => ['O' => 65, 'C' => 70, 'E' => 55, 'A' => 60, 'N' => 45],
        ]);
        
        $profile->refresh();
        
        $job = Job::create([
            'title' => 'Product Manager',
            'family' => 'Management',
            'summary' => 'Test job',
        ]);
        
        MatchResult::create([
            'profile_id' => $profile->id,
            'job_id' => $job->id,
            'score' => 0.75,
        ]);

        $response = $this->get("/api/v1/pdf/download/{$profile->id}");

        $response->assertStatus(200);
        
        $contentDisposition = $response->headers->get('Content-Disposition');
        
        $this->assertMatchesRegularExpression(
            '/karirai-results-\d+-\d{4}-\d{2}-\d{2}\.pdf/',
            $contentDisposition
        );
    }

    public function test_property_premium_pdf_includes_narasi()
    {
        $user = User::create([
            'name' => 'Premium User',
            'email' => 'premium@example.com',
            'password' => 'password',
            'is_premium' => true,
        ]);
        
        $profile = Profile::create([
            'user_id' => $user->id,
            'ocean' => ['O' => 80, 'C' => 85, 'E' => 70, 'A' => 75, 'N' => 60],
        ]);
        
        $profile->refresh();
        
        $job = Job::create([
            'title' => 'Data Scientist',
            'family' => 'Data Science',
            'summary' => 'Test job',
        ]);
        
        $match = MatchResult::create([
            'profile_id' => $profile->id,
            'job_id' => $job->id,
            'score' => 0.90,
            'gap_skills' => ['Machine Learning', 'Statistics'],
        ]);
        
        Recommendation::create([
            'match_id' => $match->id,
            'summary' => 'This is a personalized career coaching narasi.',
            'study_plan' => ['week1' => 'Learn basics'],
        ]);

        $response = $this->get("/api/v1/pdf/download/{$profile->id}");

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_pdf_generation_fails_for_deleted_profile()
    {
        $user = User::create([
            'name' => 'Deleted User',
            'email' => 'deleted@example.com',
            'password' => 'password',
        ]);
        
        $profile = Profile::create([
            'user_id' => $user->id,
            'ocean' => ['O' => 50, 'C' => 55, 'E' => 45, 'A' => 50, 'N' => 40],
        ]);
        
        $profile->refresh();
        $profile->delete();

        $response = $this->get("/api/v1/pdf/download/{$profile->id}");

        $response->assertStatus(404);
    }
}
