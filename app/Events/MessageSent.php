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
        $att = $this->message->attachment_id ? $this->message->attachment : null;

        return [
            'id' => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'body' => $this->message->body,
            'kind' => $this->message->kind,
            'created_at' => $this->message->created_at->toISOString(),
            'delivered_at' => optional($this->message->delivered_at)->toISOString(),
            'read_at' => optional($this->message->read_at)->toISOString(),
            'sender' => [
                'type' => class_basename($this->message->sender_type),
                'id'   => $this->message->sender_id,
                'name' => optional($this->message->sender)->name,
            ],
            'attachment' => $att ? [
                'url'  => $att->url,
                'mime' => $att->mime,
                'name' => $att->name,
                'size' => $att->size,
                'type' => $att->type,
            ] : null,
        ];
    }

    public function broadcastAs()
    {
        return 'MessageSent';
    }
}

