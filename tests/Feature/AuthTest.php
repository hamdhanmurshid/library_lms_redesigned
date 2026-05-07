<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the login page loads
     */
    public function test_login_page_loads(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
    }

    /**
     * Test successful login with member credentials
     */
    public function test_member_login_successful(): void
    {
        $user = User::factory()->create([
            'email' => 'member@test.com',
            'password' => bcrypt('password123'),
            'role' => 'member'
        ]);

        $response = $this->post('/login', [
            'email' => 'member@test.com',
            'password' => 'password123'
        ]);

        $response->assertRedirect(route('member.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test successful login with admin credentials
     */
    public function test_admin_login_successful(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'password123'
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test login with invalid credentials
     */
    public function test_login_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'test@test.com',
            'password' => bcrypt('password123')
        ]);

        $response = $this->post('/login', [
            'email' => 'test@test.com',
            'password' => 'wrongpassword'
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test login with non-existent email
     */
    public function test_login_with_non_existent_email(): void
    {
        $response = $this->post('/login', [
            'email' => 'nonexistent@test.com',
            'password' => 'password123'
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test logout functionality
     */
    public function test_logout_successful(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }

    /**
     * Test home page loads successfully
     */
    public function test_home_page_loads(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Test user can access member dashboard when authenticated
     */
    public function test_authenticated_member_can_access_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'member']);

        $response = $this->actingAs($user)
            ->get('/member/dashboard');

        $response->assertStatus(200);
    }

    /**
     * Test user cannot access member dashboard when not authenticated
     */
    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->get('/member/dashboard');

        // Should either redirect to login or return unauthorized
        $this->assertTrue(
            $response->status() === 302 || $response->status() === 401 || $response->status() === 403,
            "Expected 302, 401, or 403 but got {$response->status()}"
        );
    }
}
