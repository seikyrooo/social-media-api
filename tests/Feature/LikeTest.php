<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LikeTest extends TestCase
{
    public function test_a_user_counts_once_no_matter_how_often_they_like(): void
    {
        [$owner, $fan] = User::factory(2)->create();
        $post = $owner->posts()->create(['content' => 'x']);

        $this->actingAs($fan)->putJson("/api/v1/posts/$post->id/like")->assertNoContent();
        $this->actingAs($fan)->putJson("/api/v1/posts/$post->id/like")->assertNoContent();

        $this->actingAs($fan)->getJson("/api/v1/posts/$post->id")
            ->assertJsonPath('data.likes_count', 1)->assertJsonPath('data.liked', true);
        $this->actingAs($owner)->getJson("/api/v1/posts/$post->id")
            ->assertJsonPath('data.likes_count', 1)->assertJsonPath('data.liked', false);
    }

    public function test_unliking_only_removes_the_users_own_like(): void
    {
        [$owner, $fan, $other] = User::factory(3)->create();
        $post = $owner->posts()->create(['content' => 'x']);
        $post->likes()->attach([$fan->id, $other->id]);

        $this->actingAs($fan)->deleteJson("/api/v1/posts/$post->id/like")->assertNoContent();
        $this->actingAs($fan)->deleteJson("/api/v1/posts/$post->id/like")->assertNoContent();

        $this->assertSame([$other->id], $post->likes()->pluck('users.id')->all());
    }
}
