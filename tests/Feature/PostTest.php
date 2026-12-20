<?php

namespace Tests\Feature;

use App\Models\User;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class PostTest extends TestCase
{
    public function test_the_feed_is_newest_first_and_has_the_author_and_counts(): void
    {
        $andi = User::factory()->create(['name' => 'Andi']);
        $andi->posts()->create(['content' => 'pertama'])->likes()->attach($andi);
        $andi->posts()->create(['content' => 'kedua']);

        $this->actingAs($andi)->getJson('/api/v1/posts')
            ->assertOk()
            ->assertJsonPath('data.*.content', ['kedua', 'pertama'])
            ->assertJsonPath('data.*.likes_count', [0, 1])
            ->assertJsonPath('data.*.liked', [false, true])
            ->assertJsonPath('data.*.comments_count', [0, 0])
            ->assertJsonPath('data.0.user', ['id' => $andi->id, 'name' => 'Andi']);
    }

    public function test_the_feed_has_twenty_posts_per_page(): void
    {
        $user = User::factory()->create();
        $user->posts()->createMany(array_fill(0, 21, ['content' => 'x']));

        $this->actingAs($user)->getJson('/api/v1/posts')->assertJsonCount(20, 'data')->assertJsonPath('meta.total', 21);
        $this->actingAs($user)->getJson('/api/v1/posts?page=2')->assertJsonCount(1, 'data');
    }

    public function test_a_single_post_comes_with_its_comments(): void
    {
        $user = User::factory()->create(['name' => 'Andi']);
        $post = $user->posts()->create(['content' => 'x']);
        $post->comments()->create(['user_id' => $user->id, 'comment' => 'halo']);

        $this->actingAs($user)->getJson("/api/v1/posts/$post->id")
            ->assertOk()
            ->assertJsonPath('data.comments_count', 1)
            ->assertJsonPath('data.comments.0.comment', 'halo')
            ->assertJsonPath('data.comments.0.user.name', 'Andi');
    }

    public function test_a_post_can_be_created_changed_and_deleted_by_its_owner(): void
    {
        $user = User::factory()->create();

        $id = $this->actingAs($user)->postJson('/api/v1/posts', ['content' => 'lama'])
            ->assertCreated()
            ->assertJsonPath('data.likes_count', 0)
            ->json('data.id');

        $this->actingAs($user)->putJson("/api/v1/posts/$id", ['content' => 'baru'])
            ->assertOk()->assertJsonPath('data.content', 'baru');
        $this->actingAs($user)->deleteJson("/api/v1/posts/$id")->assertNoContent();
        $this->actingAs($user)->getJson("/api/v1/posts/$id")->assertNotFound()->assertExactJson(['message' => 'Not found.']);
    }

    public function test_other_users_cannot_change_or_delete_a_post(): void
    {
        [$owner, $other] = User::factory(2)->create();
        $post = $owner->posts()->create(['content' => 'asli']);

        $this->actingAs($other)->putJson("/api/v1/posts/$post->id", ['content' => 'diubah'])->assertForbidden();
        $this->actingAs($other)->deleteJson("/api/v1/posts/$post->id")->assertForbidden();

        $this->assertSame('asli', $post->fresh()->content);
    }

    #[TestWith([['content' => ''], 'content'])]
    #[TestWith([['content' => ['x']], 'content'])]
    #[TestWith([['content' => 'x', 'image_url' => 'javascript:alert(1)'], 'image_url'])]
    public function test_invalid_posts_are_rejected(array $data, string $field): void
    {
        $this->actingAs(User::factory()->create())->postJson('/api/v1/posts', $data)
            ->assertUnprocessable()->assertJsonValidationErrorFor($field);
    }

    public function test_broken_characters_are_cleaned_up(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/api/v1/posts', ['content' => "a\xFFb\0c"])->assertCreated();
        $this->actingAs($user)->getJson('/api/v1/posts')->assertOk()->assertJsonPath('data.0.content', 'a?bc');
    }

    #[TestWith(['abc'])]
    #[TestWith(['99999999999999999999'])]
    public function test_impossible_ids_are_not_found(string $id): void
    {
        $this->actingAs(User::factory()->create())->getJson("/api/v1/posts/$id")->assertNotFound();
    }

    public function test_content_is_limited_to_255_characters(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/v1/posts', ['content' => str_repeat('é', 255)])->assertCreated();
        $this->actingAs($user)->postJson('/api/v1/posts', ['content' => str_repeat('é', 256)])->assertUnprocessable();
    }
}
