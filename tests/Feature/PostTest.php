<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Tests\TestCase;

class PostTest extends TestCase
{
    public function test_anyone_can_read_the_list_newest_first_five_to_a_page(): void
    {
        $andi = User::factory()->create(['name' => 'Andi']);
        foreach (range(1, 6) as $n) {
            $andi->posts()->create(['title' => "Post nomor $n", 'body' => 'isi']);
        }

        $this->getJson('/api/posts')
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('data.0.title', 'Post nomor 6')
            ->assertJsonPath('data.0.user', ['id' => $andi->id, 'name' => 'Andi'])
            ->assertJsonPath('data.0.comments_count', 0)
            ->assertJsonPath('meta.total', 6);
        $this->getJson('/api/posts?page=2')->assertJsonPath('data.*.title', ['Post nomor 1']);
    }

    public function test_anyone_can_read_a_post_with_its_comments_in_order(): void
    {
        $post = Post::factory()->create();
        $budi = User::factory()->create(['name' => 'Budi']);
        foreach (['pertama', 'kedua'] as $body) {
            $post->comments()->make(['body' => $body])->user()->associate($budi)->save();
        }

        $this->getJson("/api/posts/$post->id")
            ->assertOk()
            ->assertJsonPath('data.comments_count', 2)
            ->assertJsonPath('data.comments.*.body', ['pertama', 'kedua'])
            ->assertJsonPath('data.comments.0.user.name', 'Budi');
    }

    public function test_a_missing_post_is_a_404(): void
    {
        $this->getJson('/api/posts/99')->assertNotFound()->assertExactJson(['message' => 'Post not found.']);
    }

    public function test_writing_a_post_needs_a_token(): void
    {
        $this->postJson('/api/posts', ['title' => 'Judul post', 'body' => 'isi'])->assertUnauthorized();
    }

    public function test_a_post_needs_a_title_of_five_characters_and_a_body(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/posts', ['title' => 'abc'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'body']);
    }

    public function test_a_new_post_belongs_to_whoever_wrote_it(): void
    {
        $andi = User::factory()->create();
        $budi = User::factory()->create();

        $this->actingAs($andi)
            ->postJson('/api/posts', ['title' => 'Judul post', 'body' => 'isi', 'user_id' => $budi->id])
            ->assertCreated();
        $this->assertDatabaseHas('posts', ['title' => 'Judul post', 'user_id' => $andi->id]);
    }

    public function test_the_author_can_change_and_delete_their_post(): void
    {
        $post = Post::factory()->create(['title' => 'Judul lama', 'body' => 'isi lama']);
        $post->comments()->make(['body' => 'komentar'])->user()->associate($post->user)->save();

        // Only the body is sent, so the title stays.
        $this->actingAs($post->user)
            ->putJson("/api/posts/$post->id", ['body' => 'isi baru'])
            ->assertOk()
            ->assertJsonPath('data.title', 'Judul lama')
            ->assertJsonPath('data.body', 'isi baru');

        $this->deleteJson("/api/posts/$post->id")->assertNoContent();
        $this->assertDatabaseEmpty('posts');
        $this->assertDatabaseEmpty('comments');
    }

    public function test_someone_else_cannot_change_or_delete_a_post(): void
    {
        $post = Post::factory()->create(['title' => 'Judul lama']);

        $this->actingAs(User::factory()->create());
        $this->putJson("/api/posts/$post->id", ['title' => 'Judul baru'])->assertForbidden();
        $this->deleteJson("/api/posts/$post->id")->assertForbidden();
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Judul lama']);
    }
}
