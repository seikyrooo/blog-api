<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Tests\TestCase;

class ApiTest extends TestCase
{
    public function test_the_front_page_lists_the_endpoints(): void
    {
        $endpoints = $this->get('/')->assertOk()->json();

        $this->assertContains('GET /api/posts', $endpoints);
        $this->assertContains('POST /api/posts/{post}/comments', $endpoints);
    }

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

    public function test_the_sample_accounts_can_log_in(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->postJson('/api/login', ['email' => 'andi@example.com', 'password' => 'password'])->assertOk();
        $this->getJson('/api/posts')->assertJsonCount(3, 'data');
    }
}
