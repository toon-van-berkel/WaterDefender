<?php

use App\Livewire\Components\Layout\SupportChat;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;
use Livewire\Livewire;

test('a sent message is not duplicated when its broadcast is received', function () {
    $component = Livewire::test(SupportChat::class)
        ->set('newMessage', 'Hello support')
        ->call('sendMessage');

    $message = Message::firstOrFail();

    $component->call('receiveMessage', [
        'chatMessage' => $message->toArray(),
    ])->assertDispatched('support-chat-message-received');

    expect($component->get('messages'))->toHaveCount(1);
});

test('only users with the target role can join its support channel', function () {
    $authorize = Broadcast::getChannels()->get('role.{roleId}');

    expect($authorize(User::factory()->create(['roles' => 1]), 1))->toBeTrue()
        ->and($authorize(User::factory()->create(['roles' => 0]), 1))->toBeFalse();
});
