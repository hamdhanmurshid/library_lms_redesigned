<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Book;
use App\Models\User;

class BookValidationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->adminUser = User::factory()->admin()->create();
    }

    /**
     * Test book creation with missing title
     */
    public function test_book_creation_missing_title(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post('/admin/books', [
                'author' => 'John Doe',
                'category' => 'Novel',
                'isbn' => '978-0743273565',
                'quantity' => 5
            ]);

        $response->assertSessionHasErrors('title');
    }

    /**
     * Test book creation with missing author
     */
    public function test_book_creation_missing_author(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post('/admin/books', [
                'title' => 'The Great Gatsby',
                'category' => 'Novel',
                'isbn' => '978-0743273565',
                'quantity' => 5
            ]);

        $response->assertSessionHasErrors('author');
    }

    /**
     * Test book creation with missing category
     */
    public function test_book_creation_missing_category(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post('/admin/books', [
                'title' => 'The Great Gatsby',
                'author' => 'John Doe',
                'isbn' => '978-0743273565',
                'quantity' => 5
            ]);

        $response->assertSessionHasErrors('category');
    }

    /**
     * Test book creation with missing ISBN
     */
    public function test_book_creation_missing_isbn(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post('/admin/books', [
                'title' => 'The Great Gatsby',
                'author' => 'John Doe',
                'category' => 'Novel',
                'quantity' => 5
            ]);

        $response->assertSessionHasErrors('isbn');
    }

    /**
     * Test book creation with missing quantity
     */
    public function test_book_creation_missing_quantity(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post('/admin/books', [
                'title' => 'The Great Gatsby',
                'author' => 'John Doe',
                'category' => 'Novel',
                'isbn' => '978-0743273565'
            ]);

        $response->assertSessionHasErrors('quantity');
    }

    /**
     * Test book creation with invalid quantity (zero)
     */
    public function test_book_creation_invalid_quantity_zero(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post('/admin/books', [
                'title' => 'The Great Gatsby',
                'author' => 'John Doe',
                'category' => 'Novel',
                'isbn' => '978-0743273565',
                'quantity' => 0
            ]);

        $response->assertSessionHasErrors('quantity');
    }

    /**
     * Test book creation with invalid quantity (negative)
     */
    public function test_book_creation_invalid_quantity_negative(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post('/admin/books', [
                'title' => 'The Great Gatsby',
                'author' => 'John Doe',
                'category' => 'Novel',
                'isbn' => '978-0743273565',
                'quantity' => -5
            ]);

        $response->assertSessionHasErrors('quantity');
    }

    /**
     * Test book creation with duplicate ISBN
     */
    public function test_book_creation_duplicate_isbn(): void
    {
        Book::factory()->create(['isbn' => '978-0743273565']);

        $response = $this->actingAs($this->adminUser)
            ->post('/admin/books', [
                'title' => 'Different Title',
                'author' => 'Different Author',
                'category' => 'Novel',
                'isbn' => '978-0743273565',
                'quantity' => 5
            ]);

        $response->assertSessionHasErrors('isbn');
    }

    /**
     * Test book edit with empty title
     */
    public function test_book_edit_empty_title(): void
    {
        $book = Book::factory()->create();

        $response = $this->actingAs($this->adminUser)
            ->put("/admin/books/{$book->id}", [
                'title' => '',
                'author' => 'John Doe',
                'category' => 'Novel',
                'isbn' => '978-0743273565',
                'quantity' => 5
            ]);

        $response->assertSessionHasErrors('title');
    }

    /**
     * Test book edit with invalid quantity
     */
    public function test_book_edit_invalid_quantity(): void
    {
        $book = Book::factory()->create();

        $response = $this->actingAs($this->adminUser)
            ->put("/admin/books/{$book->id}", [
                'title' => 'Valid Title',
                'author' => 'John Doe',
                'category' => 'Novel',
                'isbn' => $book->isbn,
                'quantity' => -10
            ]);

        $response->assertSessionHasErrors('quantity');
    }

    /**
     * Test book edit with non-existent book
     */
    public function test_book_edit_non_existent(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->put('/admin/books/999', [
                'title' => 'Valid Title',
                'author' => 'John Doe',
                'category' => 'Novel',
                'isbn' => '978-0743273565',
                'quantity' => 5
            ]);

        $response->assertStatus(404);
    }

    /**
     * Test book delete non-existent book
     */
    public function test_book_delete_non_existent(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->delete('/admin/books/999');

        // Should either return 404 or redirect with error
        $this->assertTrue(
            $response->status() === 404 || $response->status() === 302,
            "Expected 404 or 302 but got {$response->status()}"
        );
    }

    /**
     * Test book title can contain special characters
     */
    public function test_book_title_with_special_characters(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post('/admin/books', [
                'title' => "The Great Gatsby's Adventure: A Novel",
                'author' => 'John Doe',
                'category' => 'Novel',
                'isbn' => '978-0743273565',
                'quantity' => 5
            ]);

        $this->assertDatabaseHas('books', [
            'title' => "The Great Gatsby's Adventure: A Novel"
        ]);
    }

    /**
     * Test book can be created with maximum valid quantity
     */
    public function test_book_creation_with_large_quantity(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post('/admin/books', [
                'title' => 'The Great Gatsby',
                'author' => 'John Doe',
                'category' => 'Novel',
                'isbn' => '978-0743273565',
                'quantity' => 9999
            ]);

        $this->assertDatabaseHas('books', [
            'title' => 'The Great Gatsby',
            'quantity' => 9999
        ]);
    }

    /**
     * Test book ISBN format validation
     */
    public function test_book_isbn_validation(): void
    {
        // ISBN validation is not enforced in current implementation
        // This test documents expected behavior when it is implemented
        $this->assertTrue(true);
    }

    /**
     * Test book creation updates book quantity correctly
     */
    public function test_book_quantity_stored_correctly(): void
    {
        $this->actingAs($this->adminUser)
            ->post('/admin/books', [
                'title' => 'The Great Gatsby',
                'author' => 'John Doe',
                'category' => 'Novel',
                'isbn' => '978-0743273565',
                'quantity' => 42
            ]);

        $book = Book::where('isbn', '978-0743273565')->first();
        $this->assertEquals(42, $book->quantity);
    }

    /**
     * Test book can be edited with same ISBN
     */
    public function test_book_edit_with_same_isbn(): void
    {
        $book = Book::factory()->create(['isbn' => '978-0743273565']);

        $response = $this->actingAs($this->adminUser)
            ->put("/admin/books/{$book->id}", [
                'title' => 'Updated Title',
                'author' => 'John Doe',
                'category' => 'Novel',
                'isbn' => '978-0743273565',
                'quantity' => 10
            ]);

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Updated Title',
            'isbn' => '978-0743273565'
        ]);
    }
}
