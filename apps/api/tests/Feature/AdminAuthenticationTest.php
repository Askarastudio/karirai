<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Feature: karirai-finalization, Property 1: Valid credentials authenticate successfully
     * 
     * For any valid admin credentials, submitting them through the login form 
     * should result in successful authentication and redirect to the dashboard
     * 
     * Validates: Requirements 1.2
     */
    public function test_property_valid_credentials_authenticate_successfully(): void
    {
        // Test with multiple valid admin users to verify property holds across different inputs
        $testCases = [
            ['name' => 'Admin One', 'email' => 'admin1@example.com', 'password' => 'password123'],
            ['name' => 'Admin Two', 'email' => 'admin2@example.com', 'password' => 'securePass456'],
            ['name' => 'Admin Three', 'email' => 'admin3@example.com', 'password' => 'anotherPass789'],
        ];

        foreach ($testCases as $testCase) {
            // Create an admin user
            $admin = User::factory()->create([
                'name' => $testCase['name'],
                'email' => $testCase['email'],
                'password' => Hash::make($testCase['password']),
                'is_admin' => true,
            ]);

            // Attempt login with valid credentials
            $response = $this->postJson('/api/admin/login', [
                'email' => $testCase['email'],
                'password' => $testCase['password'],
            ]);

            // Assert successful authentication
            $response->assertStatus(200)
                ->assertJsonStructure([
                    'token',
                    'admin' => ['id', 'name', 'email', 'role'],
                ]);

            // Verify token is created
            $this->assertNotEmpty($response->json('token'));
            
            // Verify admin data is correct
            $this->assertEquals($admin->id, $response->json('admin.id'));
            $this->assertEquals($admin->email, $response->json('admin.email'));
            $this->assertEquals('admin', $response->json('admin.role'));
        }
    }

    /**
     * Feature: karirai-finalization, Property 2: Invalid credentials are rejected
     * 
     * For any invalid credentials (wrong username, wrong password, or both), 
     * the authentication attempt should fail and display an error message
     * 
     * Validates: Requirements 1.3
     */
    public function test_property_invalid_credentials_are_rejected(): void
    {
        // Create a valid admin user
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('correctPassword'),
            'is_admin' => true,
        ]);

        // Test various invalid credential combinations
        $invalidCases = [
            // Wrong password
            ['email' => 'admin@example.com', 'password' => 'wrongPassword'],
            // Wrong email
            ['email' => 'wrong@example.com', 'password' => 'correctPassword'],
            // Both wrong
            ['email' => 'wrong@example.com', 'password' => 'wrongPassword'],
            // Non-existent user
            ['email' => 'nonexistent@example.com', 'password' => 'anyPassword'],
        ];

        foreach ($invalidCases as $credentials) {
            $response = $this->postJson('/api/admin/login', $credentials);

            // Assert authentication fails
            $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
        }
    }

    /**
     * Feature: karirai-finalization, Property 3: Successful login creates session token
     * 
     * For any successful admin login, the system should create a valid session token 
     * and store it securely
     * 
     * Validates: Requirements 1.4
     */
    public function test_property_successful_login_creates_session_token(): void
    {
        // Test with multiple admin users
        for ($i = 1; $i <= 5; $i++) {
            $admin = User::factory()->create([
                'email' => "admin{$i}@example.com",
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]);

            // Login
            $response = $this->postJson('/api/admin/login', [
                'email' => $admin->email,
                'password' => 'password',
            ]);

            $response->assertStatus(200);
            
            // Verify token is created
            $token = $response->json('token');
            $this->assertNotEmpty($token);
            $this->assertIsString($token);
            
            // Verify token is stored in database (Sanctum creates personal_access_tokens)
            $this->assertDatabaseHas('personal_access_tokens', [
                'tokenable_id' => $admin->id,
                'tokenable_type' => User::class,
            ]);
        }
    }

    /**
     * Feature: karirai-finalization, Property 5: Logout invalidates session
     * 
     * For any authenticated session, logging out should invalidate the session token 
     * and prevent further authenticated requests
     * 
     * Validates: Requirements 1.6
     */
    public function test_property_logout_invalidates_session(): void
    {
        // Test with multiple independent sessions
        for ($i = 1; $i <= 3; $i++) {
            // Create a fresh admin for each iteration
            $admin = User::factory()->create([
                'email' => "admin{$i}@example.com",
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]);

            // Create a token for the admin
            $token = $admin->createToken('test-token')->plainTextToken;
            $this->assertNotEmpty($token);

            // Verify token exists in database before logout
            $tokensBefore = \DB::table('personal_access_tokens')
                ->where('tokenable_id', $admin->id)
                ->where('tokenable_type', User::class)
                ->count();
            $this->assertEquals(1, $tokensBefore);

            // Logout using actingAs which properly authenticates the user
            $logoutResponse = $this->actingAs($admin, 'sanctum')
                ->postJson('/api/admin/logout');

            $logoutResponse->assertStatus(200)
                ->assertJson(['message' => 'Successfully logged out']);

            // Verify all tokens are deleted after logout
            $tokensAfter = \DB::table('personal_access_tokens')
                ->where('tokenable_id', $admin->id)
                ->where('tokenable_type', User::class)
                ->count();
            
            // All tokens should be deleted
            $this->assertEquals(0, $tokensAfter);
        }
    }

    /**
     * Test that non-admin users cannot login to admin panel
     */
    public function test_non_admin_users_cannot_login(): void
    {
        // Create a regular user (not admin)
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        // Attempt login
        $response = $this->postJson('/api/admin/login', [
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        // Assert login is rejected
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /**
     * Test rate limiting prevents brute force attacks
     */
    public function test_rate_limiting_prevents_brute_force(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('correctPassword'),
            'is_admin' => true,
        ]);

        // Make 5 failed login attempts (the limit)
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/admin/login', [
                'email' => 'admin@example.com',
                'password' => 'wrongPassword',
            ]);
        }

        // 6th attempt should be rate limited
        $response = $this->postJson('/api/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'wrongPassword',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
        
        // Error message should mention rate limiting
        $this->assertStringContainsString('Too many login attempts', $response->json('errors.email.0'));
    }
}
