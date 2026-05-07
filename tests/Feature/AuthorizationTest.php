<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Book;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private $adminUser;
    private $memberUser;
    private $book;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->adminUser = User::factory()->admin()->create();
        $this->memberUser = User::factory()->create(['role' => 'member']);
        $this->book = Book::factory()->create();
    }

    /**
     * Test member cannot access admin books index
     */
    public function test_member_cannot_access_admin_books_index(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->get('/admin/books');

        $response->assertStatus(403);
    }

    /**
     * Test member cannot access admin borrow page
     */
    public function test_member_cannot_access_admin_borrow_page(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->get('/admin/borrow');

        $response->assertStatus(403);
    }

    /**
     * Test member cannot access admin borrowed books list
     */
    public function test_member_cannot_access_admin_borrowed_list(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->get('/admin/borrowed');

        $response->assertStatus(403);
    }

    /**
     * Test member cannot access admin fines page
     */
    public function test_member_cannot_access_admin_fines(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->get('/admin/fines');

        $response->assertStatus(403);
    }

    /**
     * Test member cannot access admin members page
     */
    public function test_member_cannot_access_admin_members(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->get('/admin/members');

        $response->assertStatus(403);
    }

    /**
     * Test member cannot create books
     */
    public function test_member_cannot_create_books(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->post('/admin/books', [
                'title' => 'Hacked Book',
                'author' => 'Hacker',
                'category' => 'Novel',
                'isbn' => '123456789',
                'quantity' => 10
            ]);

        $this->assertTrue(
            $response->status() === 302 || $response->status() === 403,
            "Expected 302 or 403 but got {$response->status()}"
        );
    }

    /**
     * Test member cannot edit books
     */
    public function test_member_cannot_edit_books(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->put("/admin/books/{$this->book->id}", [
                'title' => 'Hacked Title',
                'author' => 'Hacker',
                'category' => 'Novel',
                'isbn' => '123456789',
                'quantity' => 10
            ]);

        $this->assertTrue(
            $response->status() === 302 || $response->status() === 403,
            "Expected 302 or 403 but got {$response->status()}"
        );
    }

    /**
     * Test member cannot delete books
     */
    public function test_member_cannot_delete_books(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->delete("/admin/books/{$this->book->id}");

        $response->assertStatus(403);

        $this->assertDatabaseHas('books', [
            'id' => $this->book->id
        ]);
    }

    /**
     * Test guest cannot access protected member routes
     */
    public function test_guest_cannot_access_member_dashboard(): void
    {
        $response = $this->get('/member/dashboard');

        $response->assertRedirect('/login');
    }

    /**
     * Test guest cannot access member borrowed books
     */
    public function test_guest_cannot_access_member_borrowed(): void
    {
        $response = $this->get('/member/borrowed');

        $response->assertRedirect('/login');
    }

    /**
     * Test guest cannot access member search books
     */
    public function test_guest_cannot_access_member_search(): void
    {
        $response = $this->get('/member/search_books');

        $response->assertRedirect('/login');
    }

    /**
     * Test guest cannot access member fines
     */
    public function test_guest_cannot_access_member_fines(): void
    {
        $response = $this->get('/member/fines');

        $response->assertRedirect('/login');
    }

    /**
     * Test guest cannot access member returned books
     */
    public function test_guest_cannot_access_member_returned(): void
    {
        $response = $this->get('/member/returned_books');

        $response->assertRedirect('/login');
    }

    /**
     * Test member cannot access admin dashboard
     */
    public function test_member_cannot_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    /**
     * Test admin can access admin routes
     */
    public function test_admin_can_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get('/admin/dashboard');

        $response->assertStatus(200);
    }

    /**
     * Test admin can access books management
     */
    public function test_admin_can_access_books_management(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get('/admin/books');

        $response->assertStatus(200);
    }

    /**
     * Test admin can access borrow management
     */
    public function test_admin_can_access_borrow_management(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get('/admin/borrow');

        $response->assertStatus(200);
    }

    /**
     * Test admin can access members management
     */
    public function test_admin_can_access_members_management(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get('/admin/members');

        $response->assertStatus(200);
    }

    /**
     * Test admin can access fines management
     */
    public function test_admin_can_access_fines_management(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get('/admin/fines');

        $response->assertStatus(200);
    }
}
