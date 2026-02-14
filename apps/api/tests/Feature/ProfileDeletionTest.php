<?php

namespace Tests\Feature;

use App\Models\Job;
use App\Models\MatchResult;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileDeletionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Feature: karirai-finalization, Property 26: Profile deletion cascades
     * 
     * For any user profile, deleting it should soft-delete the profile and 
     * cascade to all related records (matches, recommendations)
     * 
     * Validates: Requirements 11.3
     */
    public function test_property_profile_deletion_cascades(): void
    {
        $user = User::factory()->create();
        $profile = Profile::factory()->create(['user_id' => $user->id]);
        $job = Job::factory()->create();

        // Create related matches
        $match1 = MatchResult::create([
            'profile_id' => $profile->id,
            'job_id' => $job->id,
            'score' => 0.85,
            'gap_skills' => ['PHP'],
        ]);

        $match2 = MatchResult::create([
            'profile_id' => $profile->id,
            'job_id' => $job->id,
            'score' => 0.75,
            'gap_skills' => ['Laravel'],
        ]);

        // Delete profile
        $response = $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/v1/profile/{$profile->id}");

        $response->assertStatus(200);

        // Verify profile is soft deleted
        $this->assertSoftDeleted('profiles', ['id' => $profile->id]);

        // Verify matches are soft deleted
        $this->assertSoftDeleted('matches', ['id' => $match1->id]);
        $this->assertSoftDeleted('matches', ['id' => $match2->id]);
    }

    /**
     * Feature: karirai-finalization, Property 27: Deletion maintains referential integrity
     * 
     * For any profile deletion, the system should maintain referential integrity
     * 
     * Validates: Requirements 11.4
     */
    public function test_property_deletion_maintains_referential_integrity(): void
    {
        $user = User::factory()->create();
        $profile = Profile::factory()->create(['user_id' => $user->id]);
        $job = Job::factory()->create();

        $match = MatchResult::create([
            'profile_id' => $profile->id,
            'job_id' => $job->id,
            'score' => 0.85,
            'gap_skills' => ['PHP'],
        ]);

        $profileId = $profile->id;
        $matchId = $match->id;

        // Delete profile
        $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/v1/profile/{$profile->id}");

        // Verify soft deleted records still exist in database with deleted_at
        $deletedProfile = Profile::withTrashed()->find($profileId);
        $this->assertNotNull($deletedProfile);
        $this->assertNotNull($deletedProfile->deleted_at);

        $deletedMatch = MatchResult::withTrashed()->find($matchId);
        $this->assertNotNull($deletedMatch);
        $this->assertNotNull($deletedMatch->deleted_at);

        // Verify relationships are maintained
        $this->assertEquals($profileId, $deletedMatch->profile_id);
    }

    /**
     * Feature: karirai-finalization, Property 28: Deleted profiles return 404
     * 
     * For any deleted profile, querying it should return a 404 error and 
     * not expose any deleted data
     * 
     * Validates: Requirements 11.5
     */
    public function test_property_deleted_profiles_return_404(): void
    {
        $user = User::factory()->create();
        $profile = Profile::factory()->create(['user_id' => $user->id]);
        $profileId = $profile->id;

        // Delete profile
        $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/v1/profile/{$profile->id}");

        // Try to query deleted profile
        $response = $this->getJson("/api/v1/profile/{$profileId}");

        $response->assertStatus(404);
    }

    /**
     * Test admin can view deleted profiles
     */
    public function test_admin_can_view_deleted_profiles(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        $profile = Profile::factory()->create(['user_id' => $user->id]);

        // Delete profile
        $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/v1/profile/{$profile->id}");

        // Admin views deleted profiles
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/profiles/deleted');

        $response->assertStatus(200);

        $deletedProfiles = $response->json('data');
        $this->assertGreaterThan(0, count($deletedProfiles));
    }

    /**
     * Test admin can restore deleted profiles
     */
    public function test_admin_can_restore_deleted_profiles(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        $profile = Profile::factory()->create(['user_id' => $user->id]);
        $job = Job::factory()->create();

        $match = MatchResult::create([
            'profile_id' => $profile->id,
            'job_id' => $job->id,
            'score' => 0.85,
            'gap_skills' => ['PHP'],
        ]);

        $profileId = $profile->id;
        $matchId = $match->id;

        // Delete profile
        $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/v1/profile/{$profile->id}");

        // Verify deleted
        $this->assertSoftDeleted('profiles', ['id' => $profileId]);
        $this->assertSoftDeleted('matches', ['id' => $matchId]);

        // Admin restores profile
        $response = $this->actingAs($admin, 'sanctum')
            ->postJson("/api/admin/profiles/{$profileId}/restore");

        $response->assertStatus(200);

        // Verify restored
        $this->assertDatabaseHas('profiles', [
            'id' => $profileId,
            'deleted_at' => null,
        ]);

        $this->assertDatabaseHas('matches', [
            'id' => $matchId,
            'deleted_at' => null,
        ]);
    }

    /**
     * Test user cannot delete another user's profile
     */
    public function test_user_cannot_delete_another_users_profile(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $profile = Profile::factory()->create(['user_id' => $user2->id]);

        // User1 tries to delete User2's profile
        $response = $this->actingAs($user1, 'sanctum')
            ->deleteJson("/api/v1/profile/{$profile->id}");

        $response->assertStatus(403);

        // Verify profile is not deleted
        $this->assertDatabaseHas('profiles', [
            'id' => $profile->id,
            'deleted_at' => null,
        ]);
    }
}
