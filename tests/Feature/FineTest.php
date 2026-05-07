<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Book;
use App\Models\BorrowedBook;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FineTest extends TestCase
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
        $this->book = Book::factory()->create();
    }

    /**
     * Test admin can access fines index page
     */
    public function test_admin_can_access_fines_index(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get('/admin/fines');

        $response->assertStatus(200);
    }

    /**
     * Test admin can view unpaid fines
     */
    public function test_admin_can_view_unpaid_fines(): void
    {
        $borrow = BorrowedBook::factory()->create([
            'user_id' => $this->memberUser->id,
            'book_id' => $this->book->id,
            'due_date' => Carbon::now()->subDays(5),
            'status' => 'returned',
            'return_date' => Carbon::now()
        ]);

        DB::table('fines')->insert([
            'borrow_id' => $borrow->id,
            'fine_amount' => 50,
            'days_late' => 5,
            'fine_date' => Carbon::now(),
            'status' => 'unpaid'
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/fines');

        $response->assertStatus(200);
        $response->assertSee(50); // fine amount
    }

    /**
     * Test admin can view paid fines
     */
    public function test_admin_can_view_paid_fines(): void
    {
        $borrow = BorrowedBook::factory()->create([
            'user_id' => $this->memberUser->id,
            'book_id' => $this->book->id,
            'status' => 'returned'
        ]);

        DB::table('fines')->insert([
            'borrow_id' => $borrow->id,
            'fine_amount' => 50,
            'days_late' => 5,
            'fine_date' => Carbon::now(),
            'paid_date' => Carbon::now(),
            'status' => 'paid'
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/fines');

        $response->assertStatus(200);
    }

    /**
     * Test admin can mark a fine as paid
     */
    public function test_admin_can_pay_fine(): void
    {
        $borrow = BorrowedBook::factory()->create([
            'user_id' => $this->memberUser->id,
            'book_id' => $this->book->id,
            'status' => 'returned'
        ]);

        $fine = DB::table('fines')->insertGetId([
            'borrow_id' => $borrow->id,
            'fine_amount' => 50,
            'days_late' => 5,
            'fine_date' => Carbon::now(),
            'status' => 'unpaid',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get("/admin/fines/pay/{$fine}");

        $this->assertDatabaseHas('fines', [
            'id' => $fine,
            'status' => 'paid'
        ]);

        $response->assertRedirect(route('admin.fines.index'));
        $response->assertSessionHas('success');
    }

    /**
     * Test cannot pay already paid fine
     */
    public function test_cannot_pay_already_paid_fine(): void
    {
        $borrow = BorrowedBook::factory()->create([
            'user_id' => $this->memberUser->id,
            'book_id' => $this->book->id,
            'status' => 'returned'
        ]);

        $fine = DB::table('fines')->insertGetId([
            'borrow_id' => $borrow->id,
            'fine_amount' => 50,
            'days_late' => 5,
            'fine_date' => Carbon::now(),
            'paid_date' => Carbon::now(),
            'status' => 'paid',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get("/admin/fines/pay/{$fine}");

        $response->assertSessionHas('error');
    }

    /**
     * Test pay non-existent fine returns error
     */
    public function test_pay_non_existent_fine_returns_error(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get('/admin/fines/pay/999');

        $response->assertSessionHas('error');
        $response->assertRedirect(route('admin.fines.index'));
    }

    /**
     * Test member can access their fines page
     */
    public function test_member_can_access_fines_page(): void
    {
        $response = $this->actingAs($this->memberUser)
            ->get('/member/fines');

        $response->assertStatus(200);
    }

    /**
     * Test member can pay their fine
     */
    public function test_member_can_pay_their_fine(): void
    {
        $borrow = BorrowedBook::factory()->create([
            'user_id' => $this->memberUser->id,
            'book_id' => $this->book->id,
            'due_date' => Carbon::now()->subDays(5),
            'status' => 'returned',
            'return_date' => Carbon::now()
        ]);

        $fine = DB::table('fines')->insertGetId([
            'borrow_id' => $borrow->id,
            'fine_amount' => 50,
            'days_late' => 5,
            'fine_date' => Carbon::now(),
            'status' => 'unpaid',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        $response = $this->actingAs($this->memberUser)
            ->get("/member/fine/pay/{$fine}");

        $this->assertDatabaseHas('fines', [
            'id' => $fine,
            'status' => 'paid'
        ]);

        $response->assertRedirect(route('member.fines'));
    }

    /**
     * Test member cannot pay another member's fine
     */
    public function test_member_cannot_pay_another_member_fine(): void
    {
        $otherMember = User::factory()->create(['role' => 'member']);

        $borrow = BorrowedBook::factory()->create([
            'user_id' => $otherMember->id,
            'book_id' => $this->book->id,
            'status' => 'returned'
        ]);

        $fine = DB::table('fines')->insertGetId([
            'borrow_id' => $borrow->id,
            'fine_amount' => 50,
            'days_late' => 5,
            'fine_date' => Carbon::now(),
            'status' => 'unpaid',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        $response = $this->actingAs($this->memberUser)
            ->get("/member/fine/pay/{$fine}");

        $response->assertSessionHas('error');
        
        $this->assertDatabaseHas('fines', [
            'id' => $fine,
            'status' => 'unpaid'
        ]);
    }

    /**
     * Test fine amount calculation
     */
    public function test_fine_amount_is_calculated_correctly(): void
    {
        $pastDueDate = Carbon::now()->subDays(5);
        
        $borrow = BorrowedBook::factory()->create([
            'user_id' => $this->memberUser->id,
            'book_id' => $this->book->id,
            'due_date' => $pastDueDate,
            'status' => 'borrowed',
            'return_date' => null
        ]);

        // Return the book - this should create a fine
        $this->actingAs($this->memberUser)
            ->post("/member/borrowed/return/{$borrow->id}");

        $fine = DB::table('fines')
            ->where('borrow_id', $borrow->id)
            ->first();

        $this->assertNotNull($fine);
        $this->assertGreaterThanOrEqual(5, $fine->days_late);
        $this->assertGreaterThan(0, $fine->fine_amount);
    }

    /**
     * Test multiple fines for same member
     */
    public function test_member_can_have_multiple_fines(): void
    {
        $book1 = Book::factory()->create();
        $book2 = Book::factory()->create();

        $borrow1 = BorrowedBook::factory()->create([
            'user_id' => $this->memberUser->id,
            'book_id' => $book1->id,
            'due_date' => Carbon::now()->subDays(3),
            'status' => 'returned'
        ]);

        $borrow2 = BorrowedBook::factory()->create([
            'user_id' => $this->memberUser->id,
            'book_id' => $book2->id,
            'due_date' => Carbon::now()->subDays(5),
            'status' => 'returned'
        ]);

        DB::table('fines')->insert([
            'borrow_id' => $borrow1->id,
            'fine_amount' => 30,
            'days_late' => 3,
            'fine_date' => Carbon::now(),
            'status' => 'unpaid',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('fines')->insert([
            'borrow_id' => $borrow2->id,
            'fine_amount' => 50,
            'days_late' => 5,
            'fine_date' => Carbon::now(),
            'status' => 'unpaid',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        $response = $this->actingAs($this->memberUser)
            ->get('/member/fines');

        $response->assertStatus(200);
    }
}
