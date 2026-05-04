<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_profile(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('profile.show', $user));
        $response->assertStatus(200);
        $response->assertViewIs('profile.show');
        $response->assertSee($user->name);
        $response->assertSee($user->email);
    }

    public function test_profile_shows_user_posts(): void
    {
        $user = User::factory()->create();
        Post::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('profile.show', $user));
        $response->assertStatus(200);
        $response->assertViewHas('user');
        $this->assertCount(3, $response->viewData('user')->posts);
    }
}
