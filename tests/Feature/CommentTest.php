<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Tests\TestCase;

class CommentTest extends TestCase
{
    public function test_a_comment_needs_a_token_and_a_body(): void
    {
        $post = Post::factory()->create();

        $this->postJson("/api/posts/$post->id/comments", ['body' => 'halo'])->assertUnauthorized();
        $this->actingAs(User::factory()->create())
            ->postJson("/api/posts/$post->id/comments", ['body' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrorFor('body');
    }

    public function test_a_comment_belongs_to_whoever_wrote_it(): void
    {
        $post = Post::factory()->create();
        $budi = User::factory()->create(['name' => 'Budi']);

        $this->actingAs($budi)
            ->postJson("/api/posts/$post->id/comments", ['body' => 'halo'])
            ->assertCreated()
            ->assertJsonPath('data.body', 'halo')
            ->assertJsonPath('data.user.name', 'Budi');
        $this->assertDatabaseHas('comments', ['post_id' => $post->id, 'user_id' => $budi->id]);
    }

    public function test_a_comment_on_a_missing_post_is_a_404(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/posts/99/comments', ['body' => 'halo'])
            ->assertNotFound();
    }

    public function test_the_commenter_and_the_post_author_can_delete_a_comment(): void
    {
        $first = Comment::factory()->create();
        $second = Comment::factory()->create();

        $this->actingAs($first->user)->deleteJson("/api/comments/$first->id")->assertNoContent();
        $this->actingAs($second->post->user)->deleteJson("/api/comments/$second->id")->assertNoContent();
        $this->assertDatabaseEmpty('comments');
    }

    public function test_anyone_else_cannot_delete_a_comment(): void
    {
        $comment = Comment::factory()->create();

        $this->actingAs(User::factory()->create())->deleteJson("/api/comments/$comment->id")->assertForbidden();
        $this->assertModelExists($comment);
    }
}
