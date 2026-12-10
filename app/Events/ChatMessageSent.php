<?php

namespace App\Events;

use App\Models\ChatMessage;
use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Message $chatMessage,
        public int $targetRole = 1
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel("chat.{$this->chatMessage->chat_uuid}"),
            new PrivateChannel("role.{$this->targetRole}"),
        ];
    }
}
