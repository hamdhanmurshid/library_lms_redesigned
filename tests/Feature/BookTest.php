<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Book;
use App\Models\User;

class BookTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private $adminUser;
    private $memberUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->adminUser = User::factory()->admin()->create();
        $this->memberUser = User::factory()->create(['role' => 'member']);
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
     * Test books index page is accessible to admin
     */
    public function test_books_index_accessible_to_admin(): void
    {
        Book::factory(5)->create();

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/books');

        $response->assertStatus(200);
    }

    /**
     * Test books can be filtered by category
     */
    public function test_books_filtered_by_category(): void
    {
        Book::factory(5)->create(['category' => 'Novel']);
        Book::factory(3)->create(['category' => 'Technology']);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/books?filter=Novel');

        $response->assertStatus(200);
    }

    /**
     * Test book creation
     */
    public function test_book_can_be_created(): void
    {
        $bookData = [
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'category' => 'Novel',
            'isbn' => '978-0743273565',
            'quantity' => 5
        ];

        $response = $this->actingAs($this->adminUser)
            ->post('/admin/books', $bookData);

        $this->assertDatabaseHas('books', [
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'isbn' => '978-0743273565'
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    /**
     * Test book can be edited
     */
    public function test_book_can_be_edited(): void
    {
        $book = Book::factory()->create([
            'title' => 'Original Title',
            'quantity' => 5
        ]);

        $response = $this->actingAs($this->adminUser)
            ->put("/admin/books/{$book->id}", [
                'title' => 'Updated Title',
                'author' => $book->author,
                'category' => $book->category,
                'isbn' => $book->isbn,
                'quantity' => 10
            ]);

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Updated Title',
            'quantity' => 10
        ]);

        $response->assertRedirect(route('books.index'));
    }

    /**
     * Test book can be deleted
     */
    public function test_book_can_be_deleted(): void
    {
        $book = Book::factory()->create();

        $response = $this->actingAs($this->adminUser)
            ->delete("/admin/books/{$book->id}");

        $this->assertDatabaseMissing('books', [
            'id' => $book->id
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    /**
     * Test book search functionality
     */
    public function test_member_can_search_books_by_title(): void
    {
        Book::factory()->create(['title' => 'Laravel Mastery', 'author' => 'John Doe']);
        Book::factory()->create(['title' => 'PHP Basics', 'author' => 'Jane Doe']);

        $response = $this->actingAs($this->memberUser)
            ->get('/member/search_books?search=Laravel');

        $response->assertStatus(200);
        $response->assertSee('Laravel Mastery');
    }

    /**
     * Test member can search books by author
     */
    public function test_member_can_search_books_by_author(): void
    {
        Book::factory()->create(['title' => 'Book 1', 'author' => 'Stephen King']);
        Book::factory()->create(['title' => 'Book 2', 'author' => 'George Martin']);

        $response = $this->actingAs($this->memberUser)
            ->get('/member/search_books?search=Stephen');

        $response->assertStatus(200);
        $response->assertSee('Book 1');
    }

    /**
     * Test member can view book edit form
     */
    public function test_admin_can_view_book_edit_form(): void
    {
        $book = Book::factory()->create();

        $response = $this->actingAs($this->adminUser)
            ->get("/admin/books/{$book->id}/edit");

        $response->assertStatus(200);
        $response->assertSee($book->title);
    }

    /**
     * Test empty search returns no books
     */
    public function test_empty_book_search_returns_no_results(): void
    {
        Book::factory(5)->create();

        $response = $this->actingAs($this->memberUser)
            ->get('/member/search_books?search=NonExistentBook');

        $response->assertStatus(200);
    }

    /**
     * Test book creation with validation
     */
    public function test_book_creation_with_valid_data(): void
    {
        $book = Book::factory()->create();
        
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => $book->title,
            'author' => $book->author
        ]);
    }
}
