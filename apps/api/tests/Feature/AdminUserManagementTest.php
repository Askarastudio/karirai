<?php

namespace Tests\Feature;

use App\Models\Job;
use App\Models\MatchResult;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Feature: karirai-finalization, Property 17: All users appear in table
     * 
     * For any set of users in the database, the user management table should 
     * display all of them with correct information
     * 
     * Validates: Requirements 5.1
     */
    public function test_property_all_users_appear_in_table(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create users
        $users = User::factory()->count(5)->create();

        // Get users list
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users');

        $response->assertStatus(200);

        // Verify all users are returned (including admin)
        $returnedUsers = $response->json('data');
        $this->assertGreaterThanOrEqual(6, count($returnedUsers));

        // Verify each created user appears
        foreach ($users as $user) {
            $found = collect($returnedUsers)->firstWhere('id', $user->id);
            $this->assertNotNull($found);
            $this->assertEquals($user->name, $found['name']);
            $this->assertEquals($user->email, $found['email']);
        }
    }

    /**
     * Feature: karirai-finalization, Property 18: User detail shows complete history
     * 
     * For any user, viewing their detail should display all their assessment 
     * history and match results
     * 
     * Validates: Requirements 5.2
     */
    public function test_property_user_detail_shows_complete_history(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create user with profiles and matches
        $user = User::factory()->create();
        $profiles = Profile::factory()->count(3)->create(['user_id' => $user->id]);
        $jobs = Job::factory()->count(2)->create();

        foreach ($profiles as $profile) {
            MatchResult::create([
                'profile_id' => $profile->id,
                'job_id' => $jobs->random()->id,
                'score' => 0.85,
                'gap_skills' => ['skill1', 'skill2'],
            ]);
        }

        // Get user detail
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson("/api/v1/admin/users/{$user->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'id',
                'name',
                'email',
                'profiles' => [
                    '*' => [
                        'id',
                        'ocean',
                        'created_at',
                        'matches' => [
                            '*' => ['id', 'score', 'job'],
                        ],
                    ],
                ],
            ]);

        // Verify all profiles are included
        $returnedProfiles = $response->json('profiles');
        $this->assertCount(3, $returnedProfiles);
    }

    /**
     * Feature: karirai-finalization, Property 19: Premium toggle updates immediately
     * 
     * For any user, toggling their premium status should update the database 
     * record and apply access control changes immediately
     * 
     * Validates: Requirements 5.3
     */
    public function test_property_premium_toggle_updates_immediately(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Test with multiple users
        for ($i = 0; $i < 3; $i++) {
            $user = User::factory()->create(['is_premium' => false]);

            // Toggle to premium
            $response = $this->actingAs($admin, 'sanctum')
                ->putJson("/api/v1/admin/users/{$user->id}/toggle-premium", [
                    'is_premium' => true,
                ]);

            $response->assertStatus(200);

            // Verify immediately updated in database
            $user->refresh();
            $this->assertTrue($user->is_premium);

            // Toggle back to regular
            $response = $this->actingAs($admin, 'sanctum')
                ->putJson("/api/v1/admin/users/{$user->id}/toggle-premium", [
                    'is_premium' => false,
                ]);

            $response->assertStatus(200);

            // Verify immediately updated
            $user->refresh();
            $this->assertFalse($user->is_premium);
        }
    }

    /**
     * Feature: karirai-finalization, Property 20: User search filters correctly
     * 
     * For any search criteria (name, email, premium status), the filtered 
     * results should only include matching users
     * 
     * Validates: Requirements 5.4
     */
    public function test_property_user_search_filters_correctly(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create users with specific attributes
        User::factory()->create(['name' => 'John Doe', 'email' => 'john@example.com', 'is_premium' => false]);
        User::factory()->create(['name' => 'Jane Smith', 'email' => 'jane@example.com', 'is_premium' => true]);
        User::factory()->create(['name' => 'Bob Johnson', 'email' => 'bob@example.com', 'is_premium' => false]);

        // Test search by name
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users?search=John');

        $response->assertStatus(200);
        $users = $response->json('data');
        $this->assertGreaterThan(0, count($users));

        foreach ($users as $user) {
            $matchesSearch = stripos($user['name'], 'John') !== false ||
                stripos($user['email'], 'John') !== false;
            $this->assertTrue($matchesSearch);
        }

        // Test filter by premium status
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users?premium_status=1');

        $response->assertStatus(200);
        $premiumUsers = $response->json('data');

        foreach ($premiumUsers as $user) {
            $this->assertTrue($user['is_premium']);
        }
    }

    /**
     * Feature: karirai-finalization, Property 21: Assessment history is complete
     * 
     * For any user, their assessment history should include all OCEAN profiles 
     * they have created with accurate timestamps
     * 
     * Validates: Requirements 5.5
     */
    public function test_property_assessment_history_is_complete(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create user with multiple profiles at different times
        $user = User::factory()->create();

        $profile1 = Profile::factory()->create([
            'user_id' => $user->id,
            'created_at' => now()->subDays(5),
        ]);

        $profile2 = Profile::factory()->create([
            'user_id' => $user->id,
            'created_at' => now()->subDays(3),
        ]);

        $profile3 = Profile::factory()->create([
            'user_id' => $user->id,
            'created_at' => now()->subDay(),
        ]);

        // Get user detail
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson("/api/v1/admin/users/{$user->id}");

        $response->assertStatus(200);

        $profiles = $response->json('profiles');

        // Verify all profiles are included
        $this->assertCount(3, $profiles);

        // Verify profiles have timestamps
        foreach ($profiles as $profile) {
            $this->assertArrayHasKey('created_at', $profile);
            $this->assertNotNull($profile['created_at']);
        }

        // Verify profiles are ordered by created_at desc
        $timestamps = collect($profiles)->pluck('created_at')->toArray();
        $sortedTimestamps = collect($profiles)->pluck('created_at')->sortDesc()->values()->toArray();
        $this->assertEquals($sortedTimestamps, $timestamps);
    }

    /**
     * Test pagination works correctly
     */
    public function test_pagination_works_correctly(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create 25 users
        User::factory()->count(25)->create();

        // Request first page with 10 items
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users?per_page=10');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'current_page',
                'per_page',
                'total',
            ]);

        $this->assertCount(10, $response->json('data'));
    }

    /**
     * Test non-admin cannot access user management
     */
    public function test_non_admin_cannot_access_user_management(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/admin/users');

        $response->assertStatus(403);
    }
}
