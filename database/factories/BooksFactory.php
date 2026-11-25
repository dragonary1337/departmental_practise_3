<?php

namespace Database\Factories;

use App\Models\books;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<books>
 */
class BooksFactory extends Factory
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
            'title' => fake()->sentence(4),
            'author' => fake()->name(),
            'category' => fake()->randomElement(books::CATEGORIES),
            'unit_price' => fake()->randomFloat(2, 1, 200),
            'description' => fake()->paragraph(),
            'availability_status' => fake()->randomElement(books::AVAILABILITY_STATUSES),
        ];
    }
}
