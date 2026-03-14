<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/dashboard', [
            'metrics' => [
                'posts_total' => Post::query()->count(),
                'posts_published' => Post::query()->where('status', 'published')->count(),
                'posts_draft' => Post::query()->where('status', 'draft')->count(),
                'posts_scheduled' => Post::query()->where('status', 'scheduled')->count(),
                'categories_total' => Category::query()->count(),
                'tags_total' => Tag::query()->count(),
                'comments_total' => Comment::query()->count(),
                'comments_pending' => Comment::query()->where('approved', false)->count(),
            ],
        ]);
    }
}
