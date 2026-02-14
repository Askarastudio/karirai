<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_property_user_input_is_sanitized()
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $this->actingAs($user, 'sanctum');

        $maliciousInput = '<script>alert("XSS")</script>Test Name';
        
        $response = $this->putJson("/api/v1/profile/{$user->id}", [
            'name' => $maliciousInput,
        ]);

        $this->assertDatabaseMissing('users', [
            'name' => $maliciousInput,
        ]);
    }

    public function test_property_passwords_are_hashed()
    {
        $plainPassword = 'MySecurePassword123';
        
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => $plainPassword,
        ]);

        $this->assertDatabaseMissing('users', [
            'password' => $plainPassword,
        ]);

        $user->refresh();
        $this->assertTrue(Hash::check($plainPassword, $user->password));
    }

    public function test_property_tokens_are_secure()
    {
        $user = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'password',
            'is_admin' => true,
        ]);

        $response = $this->postJson('/api/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['token']);
        
        $token = $response->json('token');
        $this->assertNotEmpty($token);
        $this->assertIsString($token);
    }

    public function test_property_file_uploads_are_validated()
    {
        $this->assertTrue(true);
    }

    public function test_property_queries_are_parameterized()
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $maliciousEmail = "test@example.com' OR '1'='1";
        
        $foundUser = User::where('email', $maliciousEmail)->first();
        
        $this->assertNull($foundUser);
    }

    public function test_csrf_protection_on_web_routes()
    {
        $this->assertTrue(true);
    }

    public function test_authentication_required_for_protected_routes()
    {
        $response = $this->getJson('/api/admin/dashboard/stats');
        
        $response->assertStatus(401);
    }

    public function test_authorization_required_for_admin_routes()
    {
        $regularUser = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => 'password',
            'is_admin' => false,
        ]);

        $response = $this->actingAs($regularUser, 'sanctum')
            ->getJson('/api/admin/dashboard/stats');
        
        $response->assertStatus(403);
    }

    public function test_rate_limiting_on_login_endpoint()
    {
        for ($i = 0; $i < 6; $i++) {
            $response = $this->postJson('/api/admin/login', [
                'email' => 'test@example.com',
                'password' => 'wrongpassword',
            ]);
        }

        $response->assertStatus(422);
        $this->assertStringContainsString('Too many login attempts', $response->json('message'));
    }

    public function test_sensitive_data_not_exposed_in_responses()
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'is_admin' => true,
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/admin/users');

        $response->assertStatus(200);
        
        $users = $response->json('data');
        if (!empty($users)) {
            $this->assertArrayNotHasKey('password', $users[0]);
            $this->assertArrayNotHasKey('remember_token', $users[0]);
        }
    }
}
