<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CommentController extends Controller
{
    public function index(): Response
    {
        $filters = request()->only('status', 'search');

        $comments = Comment::query()
            ->with(['user:id,name', 'post:id,title,slug,user_id'])
            ->when(
                $filters['status'] ?? null,
                fn ($query, string $status) => $query->where('approved', $status === 'approved')
            )
            ->when(
                $filters['search'] ?? null,
                fn ($query, string $search) => $query->where('body', 'like', '%'.$search.'%')
            )
            ->latest()
            ->paginate(12);

        return Inertia::render('admin/comments/index', [
            'comments' => $comments,
            'filters' => $filters,
        ]);
    }

    public function approve(Comment $comment): RedirectResponse
    {
        $this->authorize('approve', $comment);

        $comment->update(['approved' => true]);

        return redirect()
            ->route('admin.comments.index')
            ->with('success', 'Comentario aprobado.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return redirect()
            ->route('admin.comments.index')
            ->with('success', 'Comentario eliminado.');
    }
}
