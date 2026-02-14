<?php

namespace Tests\Feature;

use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSkillManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Feature: karirai-finalization, Property 12: All skills appear in table
     * 
     * For any set of skills in the database, the skills management table should 
     * display all of them with correct data
     * 
     * Validates: Requirements 4.1
     */
    public function test_property_all_skills_appear_in_table(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create skills
        $skills = Skill::factory()->count(5)->create();

        // Get skills list
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/skills');

        $response->assertStatus(200);

        // Verify all skills are returned
        $returnedSkills = $response->json('data');
        $this->assertCount(5, $returnedSkills);

        // Verify each skill has correct data
        foreach ($skills as $skill) {
            $found = collect($returnedSkills)->firstWhere('id', $skill->id);
            $this->assertNotNull($found);
            $this->assertEquals($skill->name, $found['name']);
            $this->assertEquals($skill->category, $found['category']);
        }
    }

    /**
     * Feature: karirai-finalization, Property 13: Duplicate skill names are rejected
     * 
     * For any existing skill name, attempting to create another skill with the 
     * same name should fail validation
     * 
     * Validates: Requirements 4.2
     */
    public function test_property_duplicate_skill_names_are_rejected(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create a skill
        $existingSkill = Skill::factory()->create(['name' => 'Python Programming']);

        // Try to create another skill with the same name
        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/skills', [
                'name' => 'Python Programming',
                'category' => 'Technical',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);

        // Verify only one skill with that name exists
        $this->assertEquals(1, Skill::where('name', 'Python Programming')->count());
    }

    /**
     * Feature: karirai-finalization, Property 14: Skill editing maintains relationships
     * 
     * For any skill with associated jobs, editing the skill should preserve 
     * all job-skill relationships
     * 
     * Validates: Requirements 4.3
     */
    public function test_property_skill_editing_maintains_relationships(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create skill and jobs
        $skill = Skill::factory()->create(['name' => 'Original Name']);
        $jobs = Job::factory()->count(3)->create();

        // Attach jobs to skill
        $skill->jobs()->attach($jobs->pluck('id'));

        // Verify relationships exist
        $this->assertEquals(3, $skill->jobs()->count());

        // Update skill
        $response = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/admin/skills/{$skill->id}", [
                'name' => 'Updated Name',
                'category' => 'Updated Category',
            ]);

        $response->assertStatus(200);

        // Verify relationships are maintained
        $skill->refresh();
        $this->assertEquals(3, $skill->jobs()->count());
        $this->assertEquals('Updated Name', $skill->name);
    }

    /**
     * Feature: karirai-finalization, Property 15: Skill detail shows all related jobs
     * 
     * For any skill, viewing its detail should display all jobs that are 
     * associated with that skill
     * 
     * Validates: Requirements 4.4
     */
    public function test_property_skill_detail_shows_all_related_jobs(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create skill and jobs
        $skill = Skill::factory()->create();
        $jobs = Job::factory()->count(4)->create();

        // Attach jobs to skill
        $skill->jobs()->attach($jobs->pluck('id'));

        // Get skill detail
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson("/api/v1/admin/skills/{$skill->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'id',
                'name',
                'category',
                'jobs' => [
                    '*' => ['id', 'title', 'family'],
                ],
            ]);

        // Verify all jobs are included
        $returnedJobs = $response->json('jobs');
        $this->assertCount(4, $returnedJobs);

        foreach ($jobs as $job) {
            $found = collect($returnedJobs)->firstWhere('id', $job->id);
            $this->assertNotNull($found);
        }
    }

    /**
     * Feature: karirai-finalization, Property 16: Skill modifications maintain referential integrity
     * 
     * For any skill modification (create, update, delete), the job-skill pivot 
     * table should maintain referential integrity
     * 
     * Validates: Requirements 4.6
     */
    public function test_property_skill_modifications_maintain_referential_integrity(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Test create
        $skill = Skill::factory()->create();
        $jobs = Job::factory()->count(2)->create();
        $skill->jobs()->attach($jobs->pluck('id'));

        // Verify pivot records exist
        $this->assertDatabaseHas('job_skill', [
            'skill_id' => $skill->id,
            'job_id' => $jobs[0]->id,
        ]);

        // Test update relationships
        $newJobs = Job::factory()->count(2)->create();
        $response = $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/skills/{$skill->id}/attach-jobs", [
                'job_ids' => $newJobs->pluck('id')->toArray(),
            ]);

        $response->assertStatus(200);

        // Verify old relationships are removed and new ones added
        $this->assertDatabaseMissing('job_skill', [
            'skill_id' => $skill->id,
            'job_id' => $jobs[0]->id,
        ]);
        $this->assertDatabaseHas('job_skill', [
            'skill_id' => $skill->id,
            'job_id' => $newJobs[0]->id,
        ]);
    }

    /**
     * Test that skills with related jobs cannot be deleted
     */
    public function test_skills_with_related_jobs_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create skill with related jobs
        $skill = Skill::factory()->create();
        $jobs = Job::factory()->count(2)->create();
        $skill->jobs()->attach($jobs->pluck('id'));

        // Try to delete skill
        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/admin/skills/{$skill->id}");

        $response->assertStatus(422)
            ->assertJson([
                'job_count' => 2,
            ]);

        // Verify skill still exists
        $this->assertDatabaseHas('skills', ['id' => $skill->id]);
    }

    /**
     * Test that skills without related jobs can be deleted
     */
    public function test_skills_without_related_jobs_can_be_deleted(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create skill without related jobs
        $skill = Skill::factory()->create();

        // Delete skill
        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/admin/skills/{$skill->id}");

        $response->assertStatus(200);

        // Verify skill is deleted
        $this->assertDatabaseMissing('skills', ['id' => $skill->id]);
    }

    /**
     * Test skills list includes jobs count
     */
    public function test_skills_list_includes_jobs_count(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create skills with different job counts
        $skill1 = Skill::factory()->create();
        $skill2 = Skill::factory()->create();

        $jobs1 = Job::factory()->count(3)->create();
        $jobs2 = Job::factory()->count(5)->create();

        $skill1->jobs()->attach($jobs1->pluck('id'));
        $skill2->jobs()->attach($jobs2->pluck('id'));

        // Get skills list
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/skills');

        $response->assertStatus(200);

        $skills = $response->json('data');
        $foundSkill1 = collect($skills)->firstWhere('id', $skill1->id);
        $foundSkill2 = collect($skills)->firstWhere('id', $skill2->id);

        $this->assertEquals(3, $foundSkill1['jobs_count']);
        $this->assertEquals(5, $foundSkill2['jobs_count']);
    }

    /**
     * Test non-admin cannot access skill management
     */
    public function test_non_admin_cannot_access_skill_management(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/admin/skills');

        $response->assertStatus(403);
    }
}
