<?php

namespace Database\Factories;

use App\Models\AuthorDetail;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Author;

/**
 * @extends Factory<AuthorDetail>
 */
class AuthorDetailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author_id' => Author::factory(),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->address(),
        ];
    }
}
