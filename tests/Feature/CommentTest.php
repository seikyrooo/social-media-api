<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class CommentTest extends TestCase
{
    public function test_comments_belong_to_an_existing_post_and_cannot_be_empty(): void
    {
        $user = User::factory()->create(['name' => 'Andi']);
        $post = $user->posts()->create(['content' => 'x']);

        $this->actingAs($user)->postJson("/api/v1/posts/$post->id/comments", ['comment' => 'halo'])
            ->assertCreated()->assertJsonPath('data.user.name', 'Andi');
        $this->actingAs($user)->postJson("/api/v1/posts/$post->id/comments", ['comment' => ''])->assertUnprocessable();
        $this->actingAs($user)->postJson('/api/v1/posts/999/comments', ['comment' => 'halo'])->assertNotFound();
    }

    public function test_only_the_author_and_the_post_owner_can_delete_a_comment(): void
    {
        [$owner, $author, $other] = User::factory(3)->create();
        $post = $owner->posts()->create(['content' => 'x']);
        [$first, $second] = $post->comments()->createMany(array_fill(0, 2, ['user_id' => $author->id, 'comment' => 'x']));

        $this->actingAs($other)->deleteJson("/api/v1/comments/$first->id")->assertForbidden();
        $this->actingAs($author)->deleteJson("/api/v1/comments/$first->id")->assertNoContent();
        $this->actingAs($owner)->deleteJson("/api/v1/comments/$second->id")->assertNoContent();
    }

    public function test_comments_on_a_deleted_post_stay_protected(): void
    {
        [$owner, $author, $other] = User::factory(3)->create();
        $post = $owner->posts()->create(['content' => 'x']);
        $comment = $post->comments()->create(['user_id' => $author->id, 'comment' => 'x']);
        $post->delete();

        $this->actingAs($other)->deleteJson("/api/v1/comments/$comment->id")->assertForbidden();
        $this->actingAs($author)->deleteJson("/api/v1/comments/$comment->id")->assertNoContent();
    }
}
