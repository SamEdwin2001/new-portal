<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class NewMessagePing implements ShouldBroadcastNow
{
    use SerializesModels;

    public int $conversation_id;
    public string $body;
    public array $sender;   // ['id'=>..,'name'=>..,'type'=>..]
    public string $created_at;

    protected string $recipientGuard;
    protected int $recipientId;

    public function __construct(
        int $conversationId,
        string $body,
        array $sender,
        string $createdAtIso,
        string $recipientGuard,
        int $recipientId
    ) {
        $this->conversation_id = $conversationId;
        $this->body            = $body;
        $this->sender          = $sender;
        $this->created_at      = $createdAtIso;

        $this->recipientGuard  = $recipientGuard; // 'employee' | 'client'
        $this->recipientId     = $recipientId;
    }

    public function broadcastOn()
    {
        // one recipient per event instance
        return new PrivateChannel('users.' . $this->recipientGuard . '.' . $this->recipientId);
    }

    public function broadcastAs(): string
    {
        return 'NewMessagePing';
    }
}
