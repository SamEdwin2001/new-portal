<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Pusher\Pusher;

class BroadcastAuthController extends Controller
{
    public function authenticate(Request $request)
    {
        $user = $request->user();
        abort_unless($user instanceof Client, 403, 'Client token required.');

        $socketId = $request->input('socket_id');
        $channel  = $request->input('channel_name');
        abort_if(!$socketId || !$channel, 422, 'Missing socket_id or channel_name.');

        $name = preg_replace('/^private-/', '', $channel);
        $authorized = false;

        if (preg_match('/^conversations\.(\d+)$/', $name, $m)) {
            $conv = Conversation::find((int) $m[1]);
            $authorized = $conv && $conv->hasParticipant(Client::class, $user->id);
        } elseif (preg_match('/^users\.client\.(\d+)$/', $name, $m)) {
            $authorized = (int) $m[1] === (int) $user->id;
        }

        abort_unless($authorized, 403, 'Unauthorized channel.');

        $cfg = config('broadcasting.connections.pusher');
        $pusher = new Pusher(
            $cfg['key'],
            $cfg['secret'],
            $cfg['app_id'],
            [
                'cluster' => $cfg['options']['cluster'] ?? 'ap2',
                'useTLS'  => true,
            ]
        );

        return response($pusher->authorizeChannel($channel, $socketId))
            ->header('Content-Type', 'application/json');
    }
}
