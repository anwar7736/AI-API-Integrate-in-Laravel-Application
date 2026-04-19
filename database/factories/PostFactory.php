<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(rand(3, 6));

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(10, 9999),
            'category' => fake()->randomElement(['Design', 'Growth', 'Engineering', 'Writing', 'Remote Work']),
            'excerpt' => fake()->paragraph(),
            'content' => implode("\n\n", fake()->paragraphs(rand(5, 8))),
            'reading_time' => fake()->numberBetween(4, 12),
            'is_featured' => false,
            'published_at' => now()->subDays(fake()->numberBetween(1, 45)),
        ];
    }

    public function featured(): static
    {
        return $this->state(fn () => [
            'is_featured' => true,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'published_at' => null,
        ]);
    }
}
