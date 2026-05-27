<?php

/*

use Illuminate\Support\Facades\Broadcast;
use App\Models\Conversation;

use Illuminate\Support\Facades\Log;

Broadcast::channel('conversations.{conversation}', function ($user, $conversationId) {
    $conv  = Conversation::find($conversationId);
    $actor = auth('employee')->user() ?: auth('client')->user();
    return $actor && $conv && $conv->hasParticipant(get_class($actor), $actor->getKey());
});

Broadcast::channel('users.{guard}.{id}', function ($user, $guard, $id) {
    $actor = auth($guard)->user();
    $ok = $actor && (string)$actor->getKey() === (string)$id;
    Log::info('USER CH AUTH', ['guard'=>$guard,'route_id'=>$id,'actor'=>$actor? get_class($actor).'#'.$actor->id : null,'authorized'=>$ok]);
    return $ok;
});
*/


use App\Models\Conversation;
use Illuminate\Support\Facades\Auth;

Broadcast::channel('conversations.{conversationId}', function ($user, $conversationId) {
    $actor = Auth::guard('employee')->user() ?? Auth::guard('client')->user();
    if (!$actor) return false;
    $conv = Conversation::find($conversationId);
    return $conv ? $conv->hasParticipant(get_class($actor), $actor->getKey()) : false;
});

// Per-user channels for pings & receipts
Broadcast::channel('users.employee.{id}', function ($user, $id) {
    $emp = Auth::guard('employee')->user();
    return $emp && (int)$emp->id === (int)$id;
});

Broadcast::channel('users.client.{id}', function ($user, $id) {
    $cli = Auth::guard('client')->user();
    return $cli && (int)$cli->id === (int)$id;
});
