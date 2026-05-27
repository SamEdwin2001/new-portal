<?php

namespace App\Policies;

use App\Models\Conversation;

class ConversationPolicy
{
    public function view($actor, Conversation $conversation): bool {
        return $conversation->hasParticipant($actor);
    }

    public function sendMessage($actor, Conversation $conversation): bool {
        return $conversation->hasParticipant($actor);
    }
}

?>