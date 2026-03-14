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
        $title = $this->faker->sentence(6, true);
        $status = $this->faker->randomElement(['draft', 'published', 'scheduled']);
        $paragraphs = $this->faker->paragraphs($this->faker->numberBetween(3, 7));
        $content = implode("\n\n", array_map(
            static fn (string $text): string => '<p>' . $text . '</p>',
            $paragraphs
        ));
        $publishedAt = match ($status) {
            'published' => now()->subDays($this->faker->numberBetween(1, 30)),
            'scheduled' => now()->addDays($this->faker->numberBetween(1, 30)),
            default => null,
        };

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => $this->faker->sentence(20, true),
            'content' => $content,
            'featured_image' => null,
            'status' => $status,
            'published_at' => $publishedAt,
        ];
    }
}
