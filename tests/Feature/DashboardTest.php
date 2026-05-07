<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Book;
use App\Models\BorrowedBook;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private $adminUser;
    private $memberUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->adminUser = User::factory()->admin()->create();
        $this->memberUser = User::factory()->create(['role' => 'member']);
    }

    /**
     * Test member dashboard loads
     */
    public function test_member_dashboard_loads(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->get('/member/dashboard');

        $response->assertStatus(200);
    }

    /**
     * Test admin dashboard loads
     */
    public function test_admin_dashboard_loads(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get('/admin/dashboard');

        $response->assertStatus(200);
    }

    /**
     * Test admin dashboard stats endpoint
     */
    public function test_admin_dashboard_stats_endpoint(): void
    {
        Book::factory(10)->create(['quantity' => 5]);
        User::factory(5)->create(['role' => 'member']);

        $book = Book::first();
        BorrowedBook::factory(3)->create([
            'book_id' => $book->id,
            'status' => 'borrowed'
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/dashboard/stats');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'books',
            'members',
            'borrowed'
        ]);
    }

    /**
     * Test admin stats return correct book count
     */
    public function test_admin_stats_book_count(): void
    {
        Book::factory(5)->create(['quantity' => 3]);
        Book::factory(3)->create(['quantity' => 2]);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/dashboard/stats');

        $stats = $response->json();
        $expectedBooks = (5 * 3) + (3 * 2); // 15 + 6 = 21
        
        $this->assertEquals($expectedBooks, $stats['books']);
    }

    /**
     * Test admin stats return correct member count
     */
    public function test_admin_stats_member_count(): void
    {
        User::factory(5)->create(['role' => 'member']);
        User::factory(2)->create(['role' => 'admin']);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/dashboard/stats');

        $stats = $response->json();
        // Should count members from the table, possibly by checking members table
        $this->assertGreaterThanOrEqual(5, $stats['members']);
    }

    /**
     * Test admin stats return correct borrowed count
     */
    public function test_admin_stats_borrowed_count(): void
    {
        $member = User::factory()->create(['role' => 'member']);
        $book = Book::factory()->create();

        BorrowedBook::factory(4)->create([
            'user_id' => $member->id,
            'book_id' => $book->id,
            'status' => 'borrowed'
        ]);

        BorrowedBook::factory(2)->create([
            'user_id' => $member->id,
            'book_id' => $book->id,
            'status' => 'returned'
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/dashboard/stats');

        $stats = $response->json();
        $this->assertEquals(4, $stats['borrowed']);
    }

    /**
     * Test member dashboard is inaccessible to guests
     */
    public function test_member_dashboard_inaccessible_to_guest(): void
    {
        $response = $this->get('/member/dashboard');

        $response->assertRedirect('/login');
    }

    /**
     * Test admin dashboard is inaccessible to guests
     */
    public function test_admin_dashboard_inaccessible_to_guest(): void
    {
        $response = $this->get('/admin/dashboard');

        // Should redirect to login or return 403
        $this->assertTrue(
            $response->status() === 302 || $response->status() === 403,
            "Expected 302 or 403 but got {$response->status()}"
        );
    }

    /**
     * Test admin dashboard is inaccessible to members
     */
    public function test_admin_dashboard_inaccessible_to_member(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    /**
     * Test member dashboard with borrowed books
     */
    public function test_member_dashboard_displays_borrowed_books_summary(): void
    {
        $book = Book::factory()->create();
        BorrowedBook::factory(3)->create([
            'user_id' => $this->memberUser->id,
            'book_id' => $book->id,
            'status' => 'borrowed'
        ]);

        $response = $this->actingAs($this->memberUser)
            ->get('/member/dashboard');

        $response->assertStatus(200);
    }

    /**
     * Test member dashboard with no borrowed books
     */
    public function test_member_dashboard_with_no_borrowed_books(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->get('/member/dashboard');

        $response->assertStatus(200);
    }
}
