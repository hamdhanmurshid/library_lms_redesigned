<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Book;
use App\Models\BorrowedBook;
use App\Models\User;

class AdminControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->admin()->create();
    }

    public function test_admin_dashboard_route_uses_admin_controller_and_returns_correct_view_data(): void
    {
        $book = Book::factory()->create(['quantity' => 7]);
        $members = User::factory(4)->create(['role' => 'member']);

        $borrowedBook = BorrowedBook::factory()->create([
            'user_id' => $members->first()->id,
            'book_id' => $book->id,
            'status' => 'borrowed',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard');
        $response->assertViewHas('totalbooks', 7);
        $response->assertViewHas('members', 4);
        $response->assertViewHas('borrowed', 1);
    }
}
