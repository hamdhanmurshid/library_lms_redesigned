<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Book;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BorrowedBook>
 */
class BorrowedBookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'book_id' => Book::factory(),
            'borrow_date' => fake()->dateTimeBetween('-30 days', 'now'),
            'due_date' => fake()->dateTimeBetween('now', '+30 days'),
            'return_date' => null,
            'status' => 'borrowed',
        ];
    }

    /**
     * Indicate that the book has been returned.
     */
    public function returned(): static
    {
        return $this->state(fn (array $attributes) => [
            'return_date' => fake()->dateTimeBetween('now', '+5 days'),
            'status' => 'returned',
        ]);
    }
}
