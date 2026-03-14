<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CommentPolicy
{
    use HandlesAuthorization;

    public function approve(User $user, Comment $comment): bool
    {
        return $comment->post?->user_id === $user->id || $comment->user_id === $user->id;
    }

    public function delete(User $user, Comment $comment): bool
    {
        return $comment->post?->user_id === $user->id || $comment->user_id === $user->id;
    }
}
