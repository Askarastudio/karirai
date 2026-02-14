<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Feature: karirai-finalization, Property 4: Unauthenticated access is blocked
     * 
     * For any admin route, attempting to access it without authentication 
     * should redirect to the login page
     * 
     * Validates: Requirements 1.5
     */
    public function test_property_unauthenticated_access_is_blocked(): void
    {
        // Test multiple protected admin endpoints
        $protectedEndpoints = [
            ['method' => 'post', 'uri' => '/api/admin/logout'],
            // Add more protected endpoints as they are created
        ];

        foreach ($protectedEndpoints as $endpoint) {
            // Attempt to access without authentication
            $response = $this->{$endpoint['method'] . 'Json'}($endpoint['uri']);

            // Assert access is denied
            $response->assertStatus(401)
                ->assertJson([
                    'message' => 'Unauthenticated.',
                ]);
        }
    }

    /**
     * Test that authenticated non-admin users cannot access admin routes
     */
    public function test_authenticated_non_admin_users_cannot_access_admin_routes(): void
    {
        // Create regular users (not admins)
        $regularUsers = [
            User::factory()->create(['is_admin' => false]),
            User::factory()->create(['is_admin' => false]),
            User::factory()->create(['is_admin' => false]),
        ];

        $protectedEndpoints = [
            ['method' => 'post', 'uri' => '/api/admin/logout'],
        ];

        foreach ($regularUsers as $user) {
            // Create token for regular user
            $token = $user->createToken('test-token')->plainTextToken;

            foreach ($protectedEndpoints as $endpoint) {
                // Attempt to access with regular user token
                $response = $this->withToken($token)
                    ->{$endpoint['method'] . 'Json'}($endpoint['uri']);

                // Assert access is forbidden
                $response->assertStatus(403)
                    ->assertJson([
                        'message' => 'Unauthorized. Admin access required.',
                    ]);
            }
        }
    }

    /**
     * Test that admin users can access admin routes
     */
    public function test_admin_users_can_access_admin_routes(): void
    {
        // Create multiple admin users
        $adminUsers = [
            User::factory()->create(['is_admin' => true]),
            User::factory()->create(['is_admin' => true]),
            User::factory()->create(['is_admin' => true]),
        ];

        foreach ($adminUsers as $admin) {
            // Create token for admin user
            $token = $admin->createToken('admin-token')->plainTextToken;

            // Test logout endpoint (a protected admin route)
            $response = $this->withToken($token)
                ->postJson('/api/admin/logout');

            // Assert access is granted
            $response->assertStatus(200);
        }
    }

    /**
     * Test that expired or invalid tokens are rejected
     */
    public function test_invalid_tokens_are_rejected(): void
    {
        $invalidTokens = [
            'invalid-token-string',
            'Bearer fake-token',
            '',
            'malformed|token|format',
        ];

        foreach ($invalidTokens as $token) {
            $response = $this->withToken($token)
                ->postJson('/api/admin/logout');

            // Assert access is denied
            $response->assertStatus(401);
        }
    }
}
