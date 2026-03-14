<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(): Response
    {
        $this->authorize('viewAny', Post::class);

        $filters = request()->only('search', 'status');

        $posts = Post::query()
            ->with(['user:id,name'])
            ->withCount('comments')
            ->when(
                $filters['search'] ?? null,
                fn ($query, string $search) => $query->where('title', 'like', '%'.$search.'%')
            )
            ->when(
                $filters['status'] ?? null,
                fn ($query, string $status) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(12);

        return Inertia::render('admin/posts/index', [
            'posts' => $posts,
            'filters' => $filters,
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Post::class);

        return Inertia::render('admin/posts/create', [
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'tags' => Tag::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $this->authorize('create', Post::class);

        $data = $request->safe()->except(['featured_image']);

        $post = Post::query()->create([
            ...$data,
            'user_id' => $request->user()->id,
            'published_at' => $this->resolvePublishedAt($data['status'] ?? 'draft', $data['published_at'] ?? null),
        ]);

        $post->categories()->sync($request->input('category_ids', []));
        $post->tags()->sync($request->input('tag_ids', []));

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post creado correctamente.');
    }

    public function edit(Post $post): Response
    {
        $this->authorize('update', $post);

        return Inertia::render('admin/posts/edit', [
            'post' => $post->load(['categories:id,name', 'tags:id,name']),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'tags' => Tag::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);

        $data = $request->safe()->except(['featured_image']);

        $post->update([
            ...$data,
            'published_at' => $this->resolvePublishedAt($data['status'] ?? $post->status, $data['published_at'] ?? null),
        ]);

        $post->categories()->sync($request->input('category_ids', []));
        $post->tags()->sync($request->input('tag_ids', []));

        return redirect()
            ->route('admin.posts.edit', $post)
            ->with('success', 'Post actualizado correctamente.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post eliminado correctamente.');
    }

    private function resolvePublishedAt(string $status, ?string $publishedAt): ?string
    {
        if ($status === 'published') {
            return $publishedAt ?: now()->toDateTimeString();
        }

        if ($status === 'scheduled') {
            return $publishedAt;
        }

        return null;
    }
}
