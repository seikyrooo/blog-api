<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    // The one who wrote it, or the author of the post it is under.
    public function delete(User $user, Comment $comment): bool
    {
        return $comment->user()->is($user) || $comment->post->user()->is($user);
    }
}
