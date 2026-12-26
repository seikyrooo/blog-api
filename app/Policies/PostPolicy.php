<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

// is() compares the ids whatever type the database hands them back in.
class PostPolicy
{
    public function update(User $user, Post $post): bool
    {
        return $post->user()->is($user);
    }

    public function delete(User $user, Post $post): bool
    {
        return $post->user()->is($user);
    }
}
