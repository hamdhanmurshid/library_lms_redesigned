<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, asText: true),
            'author' => fake()->name(),
            'category' => fake()->word(),
            'isbn' => fake()->isbn13(),
            'quantity' => fake()->numberBetween(1, 20),
        ];
    }
}
