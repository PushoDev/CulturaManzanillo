<?php

namespace App\Observers;

use App\Models\Post;
use Illuminate\Support\Str;

class PostObserver
{
    public function creating(Post $post): void
    {
        $this->ensureSlug($post);
        $this->updateReadingTime($post);
    }

    public function updating(Post $post): void
    {
        if ($post->isDirty('title') || empty($post->slug)) {
            $this->ensureSlug($post);
        }

        if ($post->isDirty('content')) {
            $this->updateReadingTime($post);
        }
    }

    private function ensureSlug(Post $post): void
    {
        $baseSlug = Str::slug($post->title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Post::query()
                ->where('slug', $slug)
                ->when($post->exists, fn ($query) => $query->whereKeyNot($post->getKey()))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        $post->slug = $slug;
    }

    private function updateReadingTime(Post $post): void
    {
        $wordCount = str_word_count(strip_tags($post->content ?? ''));
        $minutes = (int) ceil($wordCount / 200);

        $post->reading_time = max(1, $minutes);
    }
}
