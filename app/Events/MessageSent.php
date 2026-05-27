<?php

/*

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use SerializesModels;

    public function __construct(public Message $message) {}

    public function broadcastOn()
    {
        return new PrivateChannel('conversations.'.$this->message->conversation_id);
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'body' => $this->message->body,
            'created_at' => $this->message->created_at->toISOString(),
            'sender' => [
                'type' => class_basename($this->message->sender_type),
                'id'   => $this->message->sender_id,
                'name' => method_exists($this->message->sender, 'getAttribute') 
                         ? $this->message->sender->name : null,
            ],
        ];
    }

    public function broadcastAs()
    {
        return 'MessageSent';
    }
}
*/

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use SerializesModels;

    public function __construct(public Message $message) {}

    public function broadcastOn()
    {
        return new PrivateChannel('conversations.' . $this->message->conversation_id);
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'body' => $this->message->body,
            'created_at' => $this->message->created_at->toISOString(),
            'sender' => [
                'type' => class_basename($this->message->sender_type),
                'id'   => $this->message->sender_id,
                'name' => optional($this->message->sender)->name,
            ],
        ];
    }

    public function broadcastAs()
    {
        return 'MessageSent';
    }
}

