<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Tests\TestCase;

class MessageTest extends TestCase
{
    private User $andi;

    private User $budi;

    private User $citra;

    protected function setUp(): void
    {
        parent::setUp();

        [$this->andi, $this->budi, $this->citra] = User::factory(3)->create();
    }

    public function test_a_conversation_has_both_directions_and_nothing_from_others(): void
    {
        $this->send($this->andi, $this->budi, 'halo budi');
        $this->send($this->budi, $this->andi, 'halo andi');
        $this->send($this->citra, $this->budi, 'dari citra');
        $this->send($this->budi, $this->budi, 'catatan pribadi budi');

        $this->actingAs($this->andi)->getJson("/api/v1/users/{$this->budi->id}/messages")
            ->assertOk()->assertJsonPath('data.*.message', ['halo andi', 'halo budi']);
    }

    public function test_sending_uses_the_logged_in_user_as_sender(): void
    {
        $this->actingAs($this->andi)
            ->postJson("/api/v1/users/{$this->budi->id}/messages", ['message' => 'halo', 'sender_id' => $this->citra->id])
            ->assertCreated()
            ->assertJsonPath('data.sender_id', $this->andi->id)
            ->assertJsonPath('data.receiver_id', $this->budi->id);

        $this->actingAs($this->andi)->postJson('/api/v1/users/999/messages', ['message' => 'halo'])->assertNotFound();
    }

    public function test_only_the_two_participants_can_read_a_message(): void
    {
        $message = $this->send($this->andi, $this->budi, 'rahasia');

        $this->actingAs($this->andi)->getJson("/api/v1/messages/$message->id")->assertOk();
        $this->actingAs($this->budi)->getJson("/api/v1/messages/$message->id")->assertOk();
        $this->actingAs($this->citra)->getJson("/api/v1/messages/$message->id")->assertForbidden();
    }

    public function test_only_the_sender_can_delete_a_message(): void
    {
        $message = $this->send($this->andi, $this->budi, 'salah kirim');

        $this->actingAs($this->budi)->deleteJson("/api/v1/messages/$message->id")->assertForbidden();
        $this->actingAs($this->andi)->deleteJson("/api/v1/messages/$message->id")->assertNoContent();
        $this->actingAs($this->budi)->getJson("/api/v1/messages/$message->id")->assertNotFound();
    }

    private function send(User $sender, User $receiver, string $message): Message
    {
        return Message::create(['sender_id' => $sender->id, 'receiver_id' => $receiver->id, 'message' => $message]);
    }
}
