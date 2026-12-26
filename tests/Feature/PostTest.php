<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Tests\TestCase;

class PostTest extends TestCase
{
    public function test_writing_a_post_needs_a_token(): void
    {
        $this->postJson('/api/post', ['title' => 'Judul post', 'body' => 'isi'])->assertUnauthorized();
    }

    public function test_a_post_needs_a_title_of_five_characters_and_a_body(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/post', ['title' => 'abc'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'body']);
    }

    public function test_a_new_post_belongs_to_whoever_wrote_it(): void
    {
        $andi = User::factory()->create();
        $budi = User::factory()->create();

        $this->actingAs($andi)
            ->postJson('/api/post', ['title' => 'Judul post', 'body' => 'isi', 'user_id' => $budi->id])
            ->assertCreated();
        $this->assertDatabaseHas('posts', ['title' => 'Judul post', 'user_id' => $andi->id]);
    }

    public function test_the_author_can_change_and_delete_their_post(): void
    {
        $post = Post::factory()->create(['title' => 'Judul lama', 'body' => 'isi lama']);

        // Only the body is sent, so the title stays.
        $this->actingAs($post->user)
            ->putJson("/api/post/$post->id", ['body' => 'isi baru'])
            ->assertOk()
            ->assertJsonPath('data.title', 'Judul lama')
            ->assertJsonPath('data.body', 'isi baru');

        $this->deleteJson("/api/post/$post->id")->assertNoContent();
        $this->assertDatabaseEmpty('posts');
    }

    public function test_someone_else_cannot_change_or_delete_a_post(): void
    {
        $post = Post::factory()->create(['title' => 'Judul lama']);

        $this->actingAs(User::factory()->create());
        $this->putJson("/api/post/$post->id", ['title' => 'Judul baru'])->assertForbidden();
        $this->deleteJson("/api/post/$post->id")->assertForbidden();
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Judul lama']);
    }
}
