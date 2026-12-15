<?php

use App\Livewire\Components\Layout\SupportChat;
use App\Livewire\Pages\Support\SupportInbox;
use App\Models\Message;
use App\Models\SupportConversation;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Str;
use Livewire\Livewire;

test('the support chat uses its native Echo listener and renders its message hooks', function () {
    $component = Livewire::test(SupportChat::class);

    expect($component->instance()->getListeners())->toBe([
        'echo:chat.'.$component->get('chatId').',ChatMessageSent' => 'receiveMessage',
    ]);

    $component
        ->assertSee('id="open-support-chat-button"', false)
        ->assertSee('command="show-support-chat"', false)
        ->assertSee('commandfor="support-chat-dialog"', false)
        ->assertSee('id="support-chat-dialog"', false)
        ->assertSee('wire:click="newChat"', false)
        ->assertSee('aria-label="Make new support chat"', false)
        ->assertSee('aria-label="Close support chat"', false)
        ->assertSee('popovertargetaction="hide"', false)
        ->assertSee('wire:submit="sendMessage"', false)
        ->assertSee('wire:model="newMessage"', false)
        ->assertSee('type="submit"', false)
        ->assertSee('support-chat-reload.window', false)
        ->assertDontSee('window.Echo.channel', false)
        ->assertSee('x-init="$nextTick(() => ($refs.messages.scrollTop = $refs.messages.scrollHeight))"', false)
        ->assertSee('x-on:toggle="$nextTick(() => ($refs.messages.scrollTop = $refs.messages.scrollHeight))"', false)
        ->assertSee('support-chat-message-received.window', false);
});

test('a valid message is stored for the active guest conversation and clears the input', function () {
    $component = Livewire::test(SupportChat::class)
        ->set('newMessage', 'Hello support')
        ->call('sendMessage')
        ->assertHasNoErrors()
        ->assertSet('newMessage', '');

    $message = Message::firstOrFail();

    expect($message->chat_uuid)->toBe($component->get('chatId'))
        ->and($message->sender_name)->toBe('Anonymous')
        ->and($message->user_id)->toBeNull()
        ->and($message->body)->toBe('Hello support')
        ->and($message->is_staff)->toBeFalse();
});

test('legacy guest sender names are displayed as anonymous', function () {
    $message = Message::create([
        'chat_uuid' => (string) Str::uuid(),
        'user_id' => null,
        'sender_name' => 'Guest',
        'body' => 'Hello support',
        'is_staff' => false,
    ]);

    expect($message->sender_name)->toBe('Anonymous')
        ->and($message->toArray()['sender_name'])->toBe('Anonymous');
});

test('empty and overlong messages are rejected without being stored', function () {
    Livewire::test(SupportChat::class)
        ->call('sendMessage')
        ->assertHasErrors(['newMessage' => 'required'])
        ->set('newMessage', str_repeat('x', 1001))
        ->call('sendMessage')
        ->assertHasErrors(['newMessage' => 'max']);

    expect(Message::count())->toBe(0);
});

test('script and SQL injection attempts remain literal message text', function () {
    $attack = "<script>alert('xss')</script>' OR 1=1 --";

    $component = Livewire::test(SupportChat::class)
        ->set('newMessage', $attack)
        ->call('sendMessage');

    $message = Message::firstOrFail();

    expect($message->body)->toBe($attack)
        ->and(Message::count())->toBe(1);

    $component->call('receiveMessage', [
        'chatMessage' => $message->toArray(),
    ])
        ->assertSee(e($attack), false)
        ->assertDontSee('<script>', false);
});

test('a sent message is not duplicated when its broadcast is received', function () {
    $component = Livewire::test(SupportChat::class)
        ->set('newMessage', 'Hello support')
        ->call('sendMessage');

    $message = Message::firstOrFail();

    $component->call('receiveMessage', [
        'chatMessage' => $message->toArray(),
    ])
        ->assertDispatched('support-chat-message-received');

    expect($component->get('messages'))->toHaveCount(1);
});

test('a broadcast message from another conversation is not added', function () {
    $component = Livewire::test(SupportChat::class);
    $message = Message::create([
        'chat_uuid' => (string) Str::uuid(),
        'sender_name' => 'Another visitor',
        'body' => 'A different conversation',
        'is_staff' => false,
    ]);

    $component->call('receiveMessage', [
        'chatMessage' => $message->toArray(),
    ])
        ->assertNotFound();
});

test('starting a new chat creates a fresh session conversation for a signed-in user', function () {
    $user = User::factory()->create();
    $previousChatId = (string) Str::uuid();

    Message::create([
        'chat_uuid' => $previousChatId,
        'user_id' => $user->id,
        'sender_name' => $user->name,
        'body' => 'Previous conversation',
        'is_staff' => false,
    ]);

    $component = Livewire::actingAs($user)
        ->test(SupportChat::class)
        ->assertSet('chatId', $previousChatId)
        ->set('newMessage', 'Unsaved draft')
        ->call('newChat')
        ->assertDispatched('support-chat-reload');

    $newChatId = $component->get('chatId');

    expect($newChatId)->not->toBe($previousChatId)
        ->and(session('chat_uuid'))->toBe($newChatId)
        ->and($component->get('messages'))->toBe([])
        ->and($component->get('newMessage'))->toBe('');

    $component->set('newMessage', 'First message')
        ->call('sendMessage');

    expect(Message::where('chat_uuid', $newChatId)->value('body'))->toBe('First message');

    Livewire::actingAs($user)
        ->test(SupportChat::class)
        ->assertSet('chatId', $newChatId);
});

test('only users with the target role can join its support channel', function () {
    $authorize = Broadcast::getChannels()->get('role.{roleId}');

    expect($authorize(User::factory()->create(['roles' => 1]), 1))->toBeTrue()
        ->and($authorize(User::factory()->create(['roles' => 0]), 1))->toBeFalse();
});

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

test('support inbox requires a support role or higher', function () {
    $user = User::factory()->create(['roles' => 0]);
    $support = User::factory()->create(['roles' => 1]);
    $admin = User::factory()->create(['roles' => 2]);

    $this->get(route('support.inbox'))->assertRedirect(route('login.show'));
    $this->actingAs($user)->get(route('support.inbox'))->assertForbidden();
    $this->actingAs($support)->get(route('support.inbox'))->assertOk();
    $this->actingAs($admin)->get(route('support.inbox'))->assertOk();
});
