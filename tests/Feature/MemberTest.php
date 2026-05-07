<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class MemberTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->adminUser = User::factory()->admin()->create();
    }

    /**
     * Test admin can access members index page
     */
    public function test_admin_can_access_members_index(): void
    {
        User::factory(5)->create(['role' => 'member']);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/members');

        $response->assertStatus(200);
    }

    /**
     * Test admin can create a member
     */
    public function test_admin_can_create_member(): void
    {
        $memberData = [
            'name' => 'John Doe',
            'email' => 'john@test.com',
            'password' => 'password123'
        ];

        $response = $this->actingAs($this->adminUser)
            ->post('/admin/members', $memberData);

        $this->assertDatabaseHas('users', [
            'name' => 'John Doe',
            'email' => 'john@test.com',
            'role' => 'member'
        ]);

        $response->assertRedirect(route('members.index'));
    }

    /**
     * Test member creation with invalid data
     */
    public function test_member_creation_with_invalid_name(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post('/admin/members', [
                'name' => '',
                'email' => 'john@test.com',
                'password' => 'password123'
            ]);

        $response->assertSessionHasErrors('name');
    }

    /**
     * Test member creation with invalid email
     */
    public function test_member_creation_with_invalid_email(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post('/admin/members', [
                'name' => 'John Doe',
                'email' => 'invalid-email',
                'password' => 'password123'
            ]);

        $response->assertSessionHasErrors('email');
    }

    /**
     * Test member creation with duplicate email
     */
    public function test_member_creation_with_duplicate_email(): void
    {
        User::factory()->create(['email' => 'john@test.com']);

        $response = $this->actingAs($this->adminUser)
            ->post('/admin/members', [
                'name' => 'Another John',
                'email' => 'john@test.com',
                'password' => 'password123'
            ]);

        $response->assertSessionHasErrors('email');
    }

    /**
     * Test member creation with short password
     */
    public function test_member_creation_with_short_password(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post('/admin/members', [
                'name' => 'John Doe',
                'email' => 'john@test.com',
                'password' => '123'
            ]);

        $response->assertSessionHasErrors('password');
    }

    /**
     * Test admin can edit a member
     */
    public function test_admin_can_edit_member(): void
    {
        $member = User::factory()->create([
            'name' => 'Original Name',
            'email' => 'original@test.com',
            'role' => 'member'
        ]);

        $response = $this->actingAs($this->adminUser)
            ->put("/admin/members/{$member->id}", [
                'name' => 'Updated Name',
                'email' => 'updated@test.com'
            ]);

        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'name' => 'Updated Name',
            'email' => 'updated@test.com'
        ]);

        $response->assertRedirect(route('members.index'));
    }

    /**
     * Test member edit with invalid email
     */
    public function test_member_edit_with_invalid_email(): void
    {
        $member = User::factory()->create(['role' => 'member']);

        $response = $this->actingAs($this->adminUser)
            ->put("/admin/members/{$member->id}", [
                'name' => 'John Doe',
                'email' => 'invalid-email'
            ]);

        $response->assertSessionHasErrors('email');
    }

    /**
     * Test member edit with duplicate email (different member)
     */
    public function test_member_edit_with_duplicate_email(): void
    {
        $member1 = User::factory()->create(['email' => 'member1@test.com', 'role' => 'member']);
        $member2 = User::factory()->create(['email' => 'member2@test.com', 'role' => 'member']);

        $response = $this->actingAs($this->adminUser)
            ->put("/admin/members/{$member1->id}", [
                'name' => 'John Doe',
                'email' => 'member2@test.com'
            ]);

        $response->assertSessionHasErrors('email');
    }

    /**
     * Test admin can delete a member
     */
    public function test_admin_can_delete_member(): void
    {
        $member = User::factory()->create(['role' => 'member']);

        $response = $this->actingAs($this->adminUser)
            ->delete("/admin/members/{$member->id}");

        $this->assertDatabaseMissing('users', [
            'id' => $member->id
        ]);

        $response->assertRedirect(route('members.index'));
    }

    /**
     * Test admin can view member details
     */
    public function test_admin_can_view_member_edit_form(): void
    {
        $member = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@test.com',
            'role' => 'member'
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get("/admin/members/{$member->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('John Doe');
        $response->assertSee('john@test.com');
    }

    /**
     * Test member has role set correctly
     */
    public function test_created_member_has_correct_role(): void
    {
        $this->actingAs($this->adminUser)
            ->post('/admin/members', [
                'name' => 'John Doe',
                'email' => 'john@test.com',
                'password' => 'password123'
            ]);

        $member = User::where('email', 'john@test.com')->first();
        $this->assertEquals('member', $member->role);
    }

    /**
     * Test member password is hashed
     */
    public function test_member_password_is_hashed(): void
    {
        $this->actingAs($this->adminUser)
            ->post('/admin/members', [
                'name' => 'John Doe',
                'email' => 'john@test.com',
                'password' => 'password123'
            ]);

        $member = User::where('email', 'john@test.com')->first();
        $this->assertNotEquals('password123', $member->password);
    }
}
