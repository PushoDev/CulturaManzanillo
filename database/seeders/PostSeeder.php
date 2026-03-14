<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::query()->get();
        $categories = Category::query()->get();
        $tags = Tag::query()->get();

        Post::factory()
            ->count(50)
            ->make()
            ->each(function (Post $post) use ($users, $categories, $tags): void {
                $post->user_id = $users->random()->id;
                $post->save();

                $categoryIds = $this->randomIds($categories, random_int(1, 3));
                $tagIds = $this->randomIds($tags, random_int(2, 5));

                $post->categories()->sync($categoryIds);
                $post->tags()->sync($tagIds);
            });
    }

    /**
     * @param Collection<int, mixed> $collection
     * @return array<int, int>
     */
    private function randomIds(Collection $collection, int $count): array
    {
        $count = min($count, $collection->count());
        $picked = $collection->random($count);

        if ($picked instanceof Collection) {
            return $picked->pluck('id')->all();
        }

        return [$picked->id];
    }
}
