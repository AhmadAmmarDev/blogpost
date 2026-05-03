<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_view_posts_index(): void
    {
        $response = $this->get('/posts');
        $response->assertStatus(200);
    }

    public function test_guests_cannot_create_posts(): void
    {
        $response = $this->get('/posts/create');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_users_can_create_posts(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/posts', [
            'title' => 'Test Post',
            'content' => 'Test Content',
        ]);

        $response->assertRedirect('/posts');
        $this->assertDatabaseHas('posts', ['title' => 'Test Post']);
    }

    public function test_users_can_edit_their_own_posts(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['author_id' => $user->id]);

        $response = $this->actingAs($user)->get("/posts/{$post->id}/edit");
        $response->assertStatus(200);
    }

    public function test_users_cannot_edit_others_posts(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $post = Post::factory()->create(['author_id' => $user1->id]);

        $response = $this->actingAs($user2)->get("/posts/{$post->id}/edit");
        $response->assertStatus(403);
    }

    public function test_admins_can_edit_any_post(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $user = User::factory()->create();
        $post = Post::factory()->create(['author_id' => $user->id]);

        $response = $this->actingAs($admin)->get("/posts/{$post->id}/edit");
        $response->assertStatus(200);
    }
}
