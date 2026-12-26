<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ApiTest extends TestCase
{
    public function test_errors_are_json_without_an_accept_header(): void
    {
        $this->get('/nothing-here')->assertNotFound()->assertExactJson(['message' => 'Not found.']);
        $this->post('/api/posts', ['title' => 'Judul post'])->assertUnauthorized()->assertJson(['message' => 'Unauthenticated.']);
        $this->actingAs(User::factory()->create())
            ->delete('/api/posts/99')->assertNotFound()->assertExactJson(['message' => 'Post not found.']);
    }

    public function test_a_post_with_broken_characters_does_not_break_the_list(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/api/posts', ['title' => "Judul \xC3\x28 rusak", 'body' => "isi \xFF"])
            ->assertCreated();

        $this->getJson('/api/posts')->assertOk()->assertJsonCount(1, 'data');
    }
}
