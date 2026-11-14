<?php

namespace Tests\Feature;

use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\Cursor;
use Tests\TestCase;

class MessageContextSenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_older_context_pages_include_sender_details(): void
    {
        $member = User::factory()->create();
        $sender = User::factory()->create();
        $chat = Chat::factory()->create(['created_by' => $member->id]);
        $chat->members()->attach($member);

        $oldest = Message::factory()->create([
            'chat_id' => $chat->id,
            'sender_id' => $sender->id,
            'created_at' => now()->subMinutes(3),
        ]);
        $previous = Message::factory()->create([
            'chat_id' => $chat->id,
            'sender_id' => $sender->id,
            'created_at' => now()->subMinutes(2),
        ]);
        $target = Message::factory()->create([
            'chat_id' => $chat->id,
            'sender_id' => $member->id,
            'created_at' => now()->subMinute(),
        ]);

        $url = '/api/v1/chats/'.$chat->id.'/messages/context/'.$target->id;
        $initial = $this->actingAs($member, 'sanctum')->getJson($url.'?limit=1')->assertOk();
        $cursor = $initial->json('prev_cursor');
        $this->assertNotEmpty($cursor);
        // SQLite compares timestamp strings literally; use its stored format for this cursor.
        $cursor = (new Cursor([
            'created_at' => $previous->created_at->format('Y-m-d H:i:s'),
            'id' => $previous->id,
            '_pointsToNextItems' => false,
        ]))->encode();

        $this->getJson($url.'?'.http_build_query(['limit' => 1, 'prev_cursor' => $cursor]))
            ->assertOk()
            ->assertJsonPath('data.0.id', $oldest->id)
            ->assertJsonPath('data.0.sender.id', $sender->id)
            ->assertJsonPath('data.0.sender.username', $sender->username);
    }
}
