<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = ['title','pair_key'];

    public function participants()
    {
        return $this->hasMany(ConversationParticipant::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    public function hasParticipant($type, $id): bool
    {
        return $this->participants()
            ->where('participant_type', $type)
            ->where('participant_id', $id)
            ->exists();
    }
}
