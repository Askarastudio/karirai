<?php

namespace Tests\Feature;

use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminJobManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Feature: karirai-finalization, Property 7: All jobs appear in table
     * 
     * For any set of jobs in the database, the jobs management table should 
     * display all of them with correct data
     * 
     * Validates: Requirements 3.1
     */
    public function test_property_all_jobs_appear_in_table(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Test with different numbers of jobs
        $jobCounts = [5, 10, 3];

        foreach ($jobCounts as $count) {
            // Create jobs
            $jobs = Job::factory()->count($count)->create();

            // Get jobs list
            $response = $this->actingAs($admin, 'sanctum')
                ->getJson('/api/admin/jobs');

            $response->assertStatus(200);

            // Verify all jobs are returned
            $returnedJobs = $response->json('data');
            $this->assertCount($count, $returnedJobs);

            // Verify each job has correct data
            foreach ($jobs as $job) {
                $found = collect($returnedJobs)->firstWhere('id', $job->id);
                $this->assertNotNull($found);
                $this->assertEquals($job->title, $found['title']);
                $this->assertEquals($job->family, $found['family']);
            }

            // Clean up for next iteration
            Job::query()->delete();
        }
    }

    /**
     * Feature: karirai-finalization, Property 8: Valid job creation succeeds
     * 
     * For any valid job data (title, family, summary), submitting it should 
     * create a new job record in the database
     * 
     * Validates: Requirements 3.3
     */
    public function test_property_valid_job_creation_succeeds(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Test with multiple valid job data
        $jobData = [
            ['title' => 'Software Engineer', 'family' => 'Technology', 'summary' => 'Develop software'],
            ['title' => 'Data Scientist', 'family' => 'Technology', 'summary' => 'Analyze data'],
            ['title' => 'Nurse', 'family' => 'Healthcare', 'summary' => 'Patient care'],
        ];

        foreach ($jobData as $data) {
            $response = $this->actingAs($admin, 'sanctum')
                ->postJson('/api/admin/jobs', $data);

            $response->assertStatus(201)
                ->assertJsonStructure([
                    'message',
                    'job' => ['id', 'title', 'family', 'summary'],
                ]);

            // Verify job was created in database
            $this->assertDatabaseHas('jobs', [
                'title' => $data['title'],
                'family' => $data['family'],
                'summary' => $data['summary'],
            ]);
        }
    }

    /**
     * Feature: karirai-finalization, Property 9: Job editing preserves data
     * 
     * For any existing job, editing it should update the record while 
     * maintaining data integrity
     * 
     * Validates: Requirements 3.4
     */
    public function test_property_job_editing_preserves_data(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create multiple jobs and update them
        for ($i = 0; $i < 3; $i++) {
            $job = Job::factory()->create();
            $originalId = $job->id;

            $updatedData = [
                'title' => 'Updated Title ' . $i,
                'family' => 'Updated Family',
                'summary' => 'Updated summary',
            ];

            $response = $this->actingAs($admin, 'sanctum')
                ->putJson("/api/admin/jobs/{$job->id}", $updatedData);

            $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Job updated successfully',
                ]);

            // Verify job was updated
            $job->refresh();
            $this->assertEquals($originalId, $job->id); // ID should not change
            $this->assertEquals($updatedData['title'], $job->title);
            $this->assertEquals($updatedData['family'], $job->family);
            $this->assertEquals($updatedData['summary'], $job->summary);
        }
    }

    /**
     * Feature: karirai-finalization, Property 10: Job deletion removes record
     * 
     * For any job, deleting it (after confirmation) should remove it from the database
     * 
     * Validates: Requirements 3.5
     */
    public function test_property_job_deletion_removes_record(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create and delete multiple jobs
        for ($i = 0; $i < 3; $i++) {
            $job = Job::factory()->create();
            $jobId = $job->id;

            // Verify job exists
            $this->assertDatabaseHas('jobs', ['id' => $jobId]);

            // Delete job
            $response = $this->actingAs($admin, 'sanctum')
                ->deleteJson("/api/admin/jobs/{$jobId}");

            $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Job deleted successfully',
                ]);

            // Verify job was deleted
            $this->assertDatabaseMissing('jobs', ['id' => $jobId]);
        }
    }

    /**
     * Feature: karirai-finalization, Property 11: Search filters correctly
     * 
     * For any search query in the jobs table, the filtered results should 
     * only include jobs matching the query
     * 
     * Validates: Requirements 3.7
     */
    public function test_property_search_filters_correctly(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create jobs with specific titles
        Job::factory()->create(['title' => 'Software Engineer', 'family' => 'Technology']);
        Job::factory()->create(['title' => 'Data Scientist', 'family' => 'Technology']);
        Job::factory()->create(['title' => 'Nurse', 'family' => 'Healthcare']);
        Job::factory()->create(['title' => 'Doctor', 'family' => 'Healthcare']);

        // Test different search queries
        $searchTests = [
            ['query' => 'Software', 'expectedCount' => 1],
            ['query' => 'Technology', 'expectedCount' => 2],
            ['query' => 'Healthcare', 'expectedCount' => 2],
            ['query' => 'Engineer', 'expectedCount' => 1],
        ];

        foreach ($searchTests as $test) {
            $response = $this->actingAs($admin, 'sanctum')
                ->getJson("/api/admin/jobs?search={$test['query']}");

            $response->assertStatus(200);

            $jobs = $response->json('data');
            $this->assertCount($test['expectedCount'], $jobs);

            // Verify all returned jobs match the search query
            foreach ($jobs as $job) {
                $matchesSearch = stripos($job['title'], $test['query']) !== false ||
                    stripos($job['family'], $test['query']) !== false ||
                    (isset($job['summary']) && stripos($job['summary'], $test['query']) !== false);

                $this->assertTrue($matchesSearch, "Job does not match search query: {$test['query']}");
            }
        }
    }

    /**
     * Test that invalid job data is rejected
     */
    public function test_invalid_job_data_is_rejected(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Test missing required fields
        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/admin/jobs', [
                'summary' => 'Missing title and family',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'family']);
    }

    /**
     * Test pagination works correctly
     */
    public function test_pagination_works_correctly(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create 25 jobs
        Job::factory()->count(25)->create();

        // Request first page with 10 items
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/jobs?per_page=10');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'current_page',
                'per_page',
                'total',
            ]);

        $this->assertCount(10, $response->json('data'));
        $this->assertEquals(25, $response->json('total'));
    }

    /**
     * Test non-admin cannot access job management
     */
    public function test_non_admin_cannot_access_job_management(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/admin/jobs');

        $response->assertStatus(403);
    }
}
