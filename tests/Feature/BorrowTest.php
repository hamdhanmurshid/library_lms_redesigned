<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Book;
use App\Models\User;
use App\Models\BorrowedBook;
use Carbon\Carbon;

class BorrowTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private $adminUser;
    private $memberUser;
    private $book;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->adminUser = User::factory()->admin()->create();
        $this->memberUser = User::factory()->create(['role' => 'member']);
        $this->book = Book::factory()->create(['quantity' => 5]);
    }

    /**
     * Test admin can access borrow index page
     */
    public function test_admin_can_access_borrow_index(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get('/admin/borrow');

        $response->assertStatus(200);
    }

    /**
     * Test book can be borrowed by admin for a member
     */
    public function test_book_can_be_borrowed(): void
    {
        $dueDate = Carbon::now()->addDays(14)->format('Y-m-d');

        $response = $this->actingAs($this->adminUser)
            ->post('/admin/borrow', [
                'user_id' => $this->memberUser->id,
                'book_id' => $this->book->id,
                'due_date' => $dueDate
            ]);

        $this->assertDatabaseHas('borrowed_books', [
            'user_id' => $this->memberUser->id,
            'book_id' => $this->book->id,
            'status' => 'borrowed'
        ]);

        // Check that book quantity decreased
        $this->assertEquals(4, $this->book->fresh()->quantity);

        $response->assertRedirect();
    }

    /**
     * Test cannot borrow book with invalid user
     */
    public function test_cannot_borrow_with_invalid_user(): void
    {
        $dueDate = Carbon::now()->addDays(14)->format('Y-m-d');

        $response = $this->actingAs($this->adminUser)
            ->post('/admin/borrow', [
                'user_id' => 999, // Non-existent user
                'book_id' => $this->book->id,
                'due_date' => $dueDate
            ]);

        $response->assertSessionHasErrors();
    }

    /**
     * Test cannot borrow with invalid book
     */
    public function test_cannot_borrow_with_invalid_book(): void
    {
        $dueDate = Carbon::now()->addDays(14)->format('Y-m-d');

        $response = $this->actingAs($this->adminUser)
            ->post('/admin/borrow', [
                'user_id' => $this->memberUser->id,
                'book_id' => 999, // Non-existent book
                'due_date' => $dueDate
            ]);

        $response->assertSessionHasErrors();
    }

    /**
     * Test cannot borrow book with past due date
     */
    public function test_cannot_borrow_with_past_due_date(): void
    {
        $pastDate = Carbon::now()->subDays(1)->format('Y-m-d');

        $response = $this->actingAs($this->adminUser)
            ->post('/admin/borrow', [
                'user_id' => $this->memberUser->id,
                'book_id' => $this->book->id,
                'due_date' => $pastDate
            ]);

        $response->assertSessionHasErrors();
    }

    /**
     * Test cannot borrow when book quantity is zero
     */
    public function test_cannot_borrow_when_quantity_is_zero(): void
    {
        $this->book->update(['quantity' => 0]);
        
        $dueDate = Carbon::now()->addDays(14)->format('Y-m-d');

        $response = $this->actingAs($this->adminUser)
            ->post('/admin/borrow', [
                'user_id' => $this->memberUser->id,
                'book_id' => $this->book->id,
                'due_date' => $dueDate
            ]);

        $response->assertSessionHas('error');
    }

    /**
     * Test admin can view borrowed books list
     */
    public function test_admin_can_view_borrowed_books(): void
    {
        BorrowedBook::factory()->create([
            'user_id' => $this->memberUser->id,
            'book_id' => $this->book->id,
            'return_date' => null
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/borrowed');

        $response->assertStatus(200);
    }

    /**
     * Test member can return a borrowed book without fine
     */
    public function test_member_can_return_book_without_fine(): void
    {
        $futureDueDate = Carbon::now()->addDays(14);
        
        $borrow = BorrowedBook::factory()->create([
            'user_id' => $this->memberUser->id,
            'book_id' => $this->book->id,
            'due_date' => $futureDueDate,
            'return_date' => null,
            'status' => 'borrowed'
        ]);

        $originalQuantity = $this->book->quantity;

        $response = $this->actingAs($this->memberUser)
            ->post("/member/borrowed/return/{$borrow->id}");

        $this->assertDatabaseHas('borrowed_books', [
            'id' => $borrow->id,
            'status' => 'returned'
        ]);

        // Check that book quantity increased
        $this->assertEquals($originalQuantity + 1, $this->book->fresh()->quantity);

        // Check that no fine was created
        $this->assertDatabaseMissing('fines', [
            'borrow_id' => $borrow->id
        ]);
    }

    /**
     * Test member can return a borrowed book with fine (overdue)
     */
    public function test_member_can_return_overdue_book_with_fine(): void
    {
        $pastDueDate = Carbon::now()->subDays(5);
        
        $borrow = BorrowedBook::factory()->create([
            'user_id' => $this->memberUser->id,
            'book_id' => $this->book->id,
            'due_date' => $pastDueDate,
            'return_date' => null,
            'status' => 'borrowed'
        ]);

        $response = $this->actingAs($this->memberUser)
            ->post("/member/borrowed/return/{$borrow->id}");

        $this->assertDatabaseHas('borrowed_books', [
            'id' => $borrow->id,
            'status' => 'returned'
        ]);

        // Check that fine was created
        $this->assertDatabaseHas('fines', [
            'borrow_id' => $borrow->id,
            'status' => 'unpaid'
        ]);
    }

    /**
     * Test member cannot return another member's book
     */
    public function test_member_cannot_return_another_member_book(): void
    {
        $otherMember = User::factory()->create(['role' => 'member']);
        
        $borrow = BorrowedBook::factory()->create([
            'user_id' => $otherMember->id,
            'book_id' => $this->book->id,
            'return_date' => null,
            'status' => 'borrowed'
        ]);

        $response = $this->actingAs($this->memberUser)
            ->post("/member/borrowed/return/{$borrow->id}");

        $response->assertSessionHas('error');

        // Book should still be borrowed
        $this->assertDatabaseHas('borrowed_books', [
            'id' => $borrow->id,
            'status' => 'borrowed',
            'return_date' => null
        ]);
    }

    /**
     * Test admin can return a borrowed book
     */
    public function test_admin_can_return_borrowed_book(): void
    {
        $futureDueDate = Carbon::now()->addDays(14);
        
        $borrow = BorrowedBook::factory()->create([
            'user_id' => $this->memberUser->id,
            'book_id' => $this->book->id,
            'due_date' => $futureDueDate,
            'return_date' => null,
            'status' => 'borrowed'
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post("/admin/borrowed/return/{$borrow->id}");

        $this->assertDatabaseHas('borrowed_books', [
            'id' => $borrow->id,
            'status' => 'returned'
        ]);
    }

    /**
     * Test member can view their borrowed books
     */
    public function test_member_can_view_their_borrowed_books(): void
    {
        BorrowedBook::factory()->create([
            'user_id' => $this->memberUser->id,
            'return_date' => null
        ]);

        $response = $this->actingAs($this->memberUser)
            ->get('/member/borrowed');

        $response->assertStatus(200);
    }

    /**
     * Test member can view their returned books
     */
    public function test_member_can_view_returned_books(): void
    {
        BorrowedBook::factory()->returned()->create([
            'user_id' => $this->memberUser->id
        ]);

        $response = $this->actingAs($this->memberUser)
            ->get('/member/returned_books');

        $response->assertStatus(200);
    }

    /**
     * Test member can view their fines
     */
    public function test_member_can_view_fines(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->get('/member/fines');

        $response->assertStatus(200);
    }

    /**
     * Test non-existent borrow record returns error
     */
    public function test_return_non_existent_borrow_returns_error(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->post('/member/borrowed/return/999');

        $response->assertSessionHas('error');
    }

    /**
     * Test member can borrow a book directly
     */
    public function test_member_can_borrow_book(): void
    {
        $originalQuantity = $this->book->quantity;

        $response = $this->actingAs($this->memberUser)
            ->post('/borrow_book', [
                'book_id' => $this->book->id,
            ]);

        $this->assertDatabaseHas('borrowed_books', [
            'user_id' => $this->memberUser->id,
            'book_id' => $this->book->id,
            'status' => 'borrowed'
        ]);

        // Check that book quantity decreased
        $this->assertEquals($originalQuantity - 1, $this->book->fresh()->quantity);

        $response->assertSessionHas('success');
    }

    /**
     * Test member cannot borrow non-existent book
     */
    public function test_member_cannot_borrow_non_existent_book(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->post('/borrow_book', [
                'book_id' => 999,
            ]);

        $response->assertSessionHasErrors('book_id');
    }

    /**
     * Test member cannot borrow out of stock book
     */
    public function test_member_cannot_borrow_out_of_stock_book(): void
    {
        $this->book->update(['quantity' => 0]);

        $response = $this->actingAs($this->memberUser)
            ->post('/borrow_book', [
                'book_id' => $this->book->id,
            ]);

        $response->assertSessionHas('error');
    }

    /**
     * Test borrowed book has 14 day default due date
     */
    public function test_borrowed_book_has_fourteen_day_due_date(): void
    {
        $this->actingAs($this->memberUser)
            ->post('/borrow_book', [
                'book_id' => $this->book->id,
            ]);

        $borrow = BorrowedBook::where('user_id', $this->memberUser->id)
            ->where('book_id', $this->book->id)
            ->first();

        $expectedDueDate = Carbon::now()->addDays(14);
        $actualDueDate = Carbon::parse($borrow->due_date);
        
        // Allow 1 second margin for timing
        $this->assertTrue(
            $actualDueDate->diffInSeconds($expectedDueDate) <= 1
        );
    }

    /**
     * Test guest cannot borrow books
     */
    public function test_guest_cannot_borrow_books(): void
    {
        $response = $this->post('/borrow_book', [
            'book_id' => $this->book->id,
        ]);

        $response->assertRedirect('/login');
    }

    /**
     * Test member can borrow multiple books
     */
    public function test_member_can_borrow_multiple_books(): void
    {
        $book1 = Book::factory()->create();
        $book2 = Book::factory()->create();

        $this->actingAs($this->memberUser)
            ->post('/borrow_book', ['book_id' => $book1->id]);

        $this->actingAs($this->memberUser)
            ->post('/borrow_book', ['book_id' => $book2->id]);

        $this->assertDatabaseHas('borrowed_books', [
            'user_id' => $this->memberUser->id,
            'book_id' => $book1->id,
        ]);

        $this->assertDatabaseHas('borrowed_books', [
            'user_id' => $this->memberUser->id,
            'book_id' => $book2->id,
        ]);
    }
}
