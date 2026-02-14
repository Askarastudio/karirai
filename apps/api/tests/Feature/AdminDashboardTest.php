<?php

namespace Tests\Feature;

use App\Models\Job;
use App\Models\MatchResult;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Feature: karirai-finalization, Property 6: Dashboard statistics match database
     * 
     * For any point in time, the dashboard statistics (user count, job count, 
     * assessment count, premium user count) should equal the actual counts in the database
     * 
     * Validates: Requirements 2.2, 6.1
     */
    public function test_property_dashboard_statistics_match_database(): void
    {
        // Create an admin user
        $admin = User::factory()->create(['is_admin' => true]);

        // Create test data
        $regularUsers = 5;
        $premiumUsers = 2;
        $jobs = 3;
        $profiles = 8;

        User::factory()->count($regularUsers)->create(['is_premium' => false]);
        User::factory()->count($premiumUsers)->create(['is_premium' => true]);
        Job::factory()->count($jobs)->create();
        Profile::factory()->count($profiles)->create();

        // Get dashboard stats
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/dashboard/stats');

        $response->assertStatus(200);

        // Verify stats match database counts
        $data = $response->json();
        
        // Verify stats match actual database counts
        $actualUsers = User::count();
        $actualJobs = Job::count();
        $actualProfiles = Profile::count();
        $actualPremium = User::where('is_premium', true)->count();
        
        $this->assertEquals($actualUsers, $data['totalUsers']);
        $this->assertEquals($actualJobs, $data['totalJobs']);
        $this->assertEquals($actualProfiles, $data['totalAssessments']);
        $this->assertEquals($actualPremium, $data['premiumUsers']);
    }

    /**
     * Feature: karirai-finalization, Property 22: Dashboard refresh updates data
     * 
     * For any dashboard state, refreshing should update all statistics and charts 
     * to reflect current database state
     * 
     * Validates: Requirements 6.6
     */
    public function test_property_dashboard_refresh_updates_data(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Initial state
        User::factory()->count(5)->create();
        Job::factory()->count(3)->create();

        // Get initial stats
        $response1 = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/dashboard/stats');

        $initialStats = $response1->json();

        // Add more data
        User::factory()->count(3)->create(['is_premium' => true]);
        Job::factory()->count(2)->create();
        Profile::factory()->count(10)->create();

        // Refresh dashboard (get stats again)
        $response2 = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/dashboard/stats');

        $updatedStats = $response2->json();

        // Verify stats have been updated
        $this->assertGreaterThan($initialStats['totalUsers'], $updatedStats['totalUsers']);
        $this->assertGreaterThan($initialStats['totalJobs'], $updatedStats['totalJobs']);
        $this->assertGreaterThan($initialStats['totalAssessments'], $updatedStats['totalAssessments']);
        $this->assertGreaterThan($initialStats['premiumUsers'], $updatedStats['premiumUsers']);
    }

    /**
     * Test that dashboard returns chart data
     */
    public function test_dashboard_returns_chart_data(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create some test data
        User::factory()->count(5)->create();
        $jobs = Job::factory()->count(3)->create();
        $profiles = Profile::factory()->count(5)->create();

        // Create match results for top jobs chart
        foreach ($profiles as $profile) {
            MatchResult::create([
                'profile_id' => $profile->id,
                'job_id' => $jobs->random()->id,
                'score' => rand(70, 100) / 100,
                'gap_skills' => [],
            ]);
        }

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/dashboard/stats');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'totalUsers',
                'totalJobs',
                'totalAssessments',
                'premiumUsers',
                'registrationData',
                'topJobs',
                'premiumDistribution',
            ]);

        // Verify chart data structure
        $data = $response->json();
        $this->assertIsArray($data['registrationData']);
        $this->assertIsArray($data['topJobs']);
        $this->assertIsArray($data['premiumDistribution']);
        
        // Verify premium distribution has correct keys
        $this->assertArrayHasKey('premium', $data['premiumDistribution']);
        $this->assertArrayHasKey('regular', $data['premiumDistribution']);
    }

    /**
     * Test that non-admin users cannot access dashboard
     */
    public function test_non_admin_cannot_access_dashboard(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/admin/dashboard/stats');

        $response->assertStatus(403);
    }

    /**
     * Test that unauthenticated users cannot access dashboard
     */
    public function test_unauthenticated_cannot_access_dashboard(): void
    {
        $response = $this->getJson('/api/v1/admin/dashboard/stats');

        $response->assertStatus(401);
    }
}
