<?php

use App\Livewire\Pages\Support\SupportInbox;
use App\Models\Message;
use App\Models\SupportConversation;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Livewire;

test('support inbox displays an associated user name or logged-in fallback', function () {
    $support = User::factory()->create(['roles' => 1]);
    $namedUser = User::factory()->create(['name' => 'Returning Customer']);
    $unnamedUser = User::factory()->create(['name' => '']);
    $namedChatId = (string) Str::uuid();
    $unnamedChatId = (string) Str::uuid();

    Message::create([
        'chat_uuid' => $namedChatId,
        'sender_name' => 'Anonymous',
        'body' => 'First message as a guest',
        'is_staff' => false,
    ]);
    Message::create([
        'chat_uuid' => $namedChatId,
        'user_id' => $namedUser->id,
        'sender_name' => $namedUser->name,
        'body' => 'I signed in',
        'is_staff' => false,
    ]);
    Message::create([
        'chat_uuid' => $unnamedChatId,
        'user_id' => $unnamedUser->id,
        'sender_name' => '',
        'body' => 'Signed-in message',
        'is_staff' => false,
    ]);

    $component = Livewire::actingAs($support)
        ->test(SupportInbox::class);
    $conversations = $component->get('conversationMeta');
    $chatData = $component->get('conversations');

    $conversationsById = collect($conversations)->keyBy('chat_uuid');

    expect($conversationsById[$namedChatId]['sender_name'])->toBe($namedUser->name)
        ->and($conversationsById[$unnamedChatId]['sender_name'])->toBe('Logged in user')
        ->and($chatData[$namedChatId]['user_id'])->toBe($namedUser->id);

    $component->call('selectChat', $namedChatId)
        ->assertSee(
            'href="'.route('supporter.profile', ['supporter' => $namedUser->id]).'"',
            false,
        )
        ->call('selectChat', $unnamedChatId)
        ->assertSee(
            'href="'.route('supporter.profile', ['supporter' => $unnamedUser->id]).'"',
            false,
        )
        ->assertSee('Logged in user');
});

test('support staff can assign and change the status of a conversation', function () {
    $support = User::factory()->create(['roles' => 1]);
    $conversation = SupportConversation::create([
        'chat_uuid' => (string) Str::uuid(),
        'sender_name' => 'Test visitor',
        'status' => 'pending',
    ]);

    Livewire::actingAs($support)
        ->test(SupportInbox::class)
        ->call('setStatus', $conversation->chat_uuid, 'pending')
        ->assertSee('Anonymous')
        ->call('assignToMe', $conversation->chat_uuid)
        ->assertSee($support->name)
        ->assertSet('activeChatId', $conversation->chat_uuid);

    expect($conversation->fresh()->assigned_to)->toBe($support->id)
        ->and($conversation->fresh()->status)->toBe('open');

    Livewire::actingAs($support)
        ->test(SupportInbox::class)
        ->call('setStatus', $conversation->chat_uuid, 'pending');

    expect($conversation->fresh()->status)->toBe('pending');
});

test('support staff can open and close the new conversation dialog', function () {
    $support = User::factory()->support()->create();

    Livewire::actingAs($support)
        ->test(SupportInbox::class)
        ->call('openNewConversation')
        ->assertSeeHtml('aria-labelledby="new-conversation-title"')
        ->assertSee('Start conversation')
        ->call('closeNewConversation')
        ->assertDontSee('Start conversation');
});
