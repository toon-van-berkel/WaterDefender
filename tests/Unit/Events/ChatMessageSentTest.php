<?php

use App\Events\ChatMessageSent;
use App\Models\Message;

test('a chat message is broadcast to its chat and the selected staff role', function () {
    $event = new ChatMessageSent(
        new Message(['chat_uuid' => 'chat-123']),
        7,
    );

    expect(array_map(
        fn ($channel) => $channel->name,
        $event->broadcastOn(),
    ))->toBe([
        'chat.chat-123',
        'private-role.7',
    ]);
});
