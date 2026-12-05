<?php

namespace Tests\\Feature;

use App\\Models\\Conversation;
use App\\Models\\User;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Illuminate\\Support\\Facades\\Hash;
use Tests\\TestCase;

class ChatOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_only_open_their_own_conversations(): void
    {
        $owner = User::create([
            'name' => 'Owner',
            'email' => 'owner@example.test',
            'password' => Hash::make('a-secure-test-password'),
        ]);
        $other = User::create([
            'name' => 'Other',
            'email' => 'other@example.test',
            'password' => Hash::make('a-secure-test-password'),
        ]);

        $conversation = Conversation::create([
            'user_id' => $owner->id,
            'title' => 'Private conversation',
            'country_code' => 'SA',
        ]);

        $this->actingAs($other)
            ->get(route('chat.show', $conversation))
            ->assertNotFound();
    }

    public function test_chat_pages_require_authentication(): void
    {
        $this->get(route('chat.index'))->assertRedirect(route('login'));
    }
}