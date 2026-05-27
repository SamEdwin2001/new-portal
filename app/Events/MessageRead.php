<?php

// app/Events/MessageRead.php
namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class MessageRead implements ShouldBroadcastNow
{
    public function __construct(
        public array $message_ids,       // which got read (or empty + read_up_to)
        public ?int $read_up_to,         // optional last id
        public int $conversation_id,
        public string $recipient_guard,  // who read
        public int $recipient_id,
        public string $sender_guard,
        public int $sender_id
    ) {}

    public function broadcastOn() {
        return new PrivateChannel("users.{$this->sender_guard}.{$this->sender_id}");
    }

    public function broadcastAs() { return 'MessageRead'; }
}
