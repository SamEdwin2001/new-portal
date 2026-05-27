<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class MessageDelivered implements ShouldBroadcastNow
{
    public function __construct(
        public int $message_id,
        public int $conversation_id,
        public string $recipient_guard, // who received (for info)
        public int $recipient_id,
        public string $sender_guard,
        public int $sender_id
    ) {}

    public function broadcastOn() {
        // deliver back ONLY to the sender
        return new PrivateChannel("users.{$this->sender_guard}.{$this->sender_id}");
    }

    public function broadcastAs() { return 'MessageDelivered'; }
}
