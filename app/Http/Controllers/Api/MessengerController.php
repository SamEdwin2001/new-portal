<?php

namespace App\Http\Controllers\Api;

use App\Events\MessageDelivered;
use App\Events\MessageRead;
use App\Events\MessageSent;
use App\Events\NewMessagePing;
use App\Http\Controllers\Controller;
use App\Models\Attachment;
use App\Models\Client;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\Employee;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MessengerController extends Controller
{
    public function contacts(Request $request): JsonResponse
    {
        $actor = $this->clientOrAbort($request);

        $contacts = Employee::orderBy('name')->get(['id', 'name', 'email'])->map(function ($c) use ($actor) {
            $pair = $this->pairKey($actor->id, $c->id);
            $conv = Conversation::where('pair_key', $pair)->first();

            $unread = 0;
            if ($conv) {
                $me = ConversationParticipant::where('conversation_id', $conv->id)
                    ->where('participant_type', Client::class)
                    ->where('participant_id', $actor->id)
                    ->first();

                $q = Message::where('conversation_id', $conv->id)
                    ->where(function ($q) use ($actor) {
                        $q->where('sender_type', '!=', Client::class)
                          ->orWhere('sender_id', '!=', $actor->id);
                    });
                if ($me && $me->last_read_at) {
                    $q->where('created_at', '>', $me->last_read_at);
                }
                $unread = $q->count();
            }

            return [
                'id'              => $c->id,
                'name'            => $c->name,
                'email'           => $c->email,
                'unread_count'    => $unread,
                'conversation_id' => $conv?->id,
            ];
        });

        return response()->json(['contacts' => $contacts]);
    }

    public function open(Request $request): JsonResponse
    {
        $actor = $this->clientOrAbort($request);
        $data  = $request->validate(['target_id' => 'required|integer']);

        $target = Employee::findOrFail($data['target_id']);

        $pair = $this->pairKey($actor->id, $target->id);
        $conv = Conversation::firstOrCreate(['pair_key' => $pair], []);

        ConversationParticipant::firstOrCreate([
            'conversation_id'  => $conv->id,
            'participant_type' => Client::class,
            'participant_id'   => $actor->id,
        ]);
        ConversationParticipant::firstOrCreate([
            'conversation_id'  => $conv->id,
            'participant_type' => Employee::class,
            'participant_id'   => $target->id,
        ]);

        $messages = $conv->messages()->with('sender:id,name')->get()
            ->map(fn ($m) => $this->formatMessage($m, $actor));

        return response()->json([
            'conversation_id' => $conv->id,
            'contact'         => ['id' => $target->id, 'name' => $target->name, 'email' => $target->email],
            'messages'        => $messages,
        ]);
    }

    public function send(Request $request): JsonResponse
    {
        $actor = $this->clientOrAbort($request);
        $data  = $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'body'            => 'nullable|string',
            'file'            => 'nullable|file|max:20480',
        ]);

        $conv = Conversation::findOrFail($data['conversation_id']);
        abort_unless($conv->hasParticipant(Client::class, $actor->id), 403);

        $body = trim((string) ($data['body'] ?? ''));
        if ($body === '' && !$request->hasFile('file')) {
            return response()->json(['message' => 'Message is empty.'], 422);
        }

        $attachmentId = null;
        $kind = 'text';

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $mime = $file->getClientMimeType();
            $type = Str::startsWith((string) $mime, 'image/') ? 'image' : 'file';
            $path = $file->store("conversations/{$conv->id}", 'public');

            $att = Attachment::create([
                'conversation_id' => $conv->id,
                'uploader_type'   => Client::class,
                'uploader_id'     => $actor->id,
                'type'            => $type,
                'disk'            => 'public',
                'path'            => $path,
                'name'            => $file->getClientOriginalName(),
                'mime'            => $mime,
                'size'            => $file->getSize(),
            ]);
            $attachmentId = $att->id;
            $kind = $type;
            if ($body === '') {
                $body = $att->name;
            }
        }

        $msg = Message::create([
            'conversation_id' => $conv->id,
            'sender_type'     => Client::class,
            'sender_id'       => $actor->id,
            'body'            => $body,
            'kind'            => $kind,
            'attachment_id'   => $attachmentId,
        ]);

        broadcast(new MessageSent($msg))->toOthers();
        $this->pingOthers($conv, $actor, $msg);

        return response()->json([
            'ok'      => true,
            'message' => $this->formatMessage($msg->load('sender:id,name'), $actor),
        ]);
    }

    public function markRead(Request $request): JsonResponse
    {
        $actor = $this->clientOrAbort($request);
        $data  = $request->validate(['conversation_id' => 'required|exists:conversations,id']);

        $conv = Conversation::findOrFail($data['conversation_id']);
        abort_unless($conv->hasParticipant(Client::class, $actor->id), 403);

        $updatedIds = Message::where('conversation_id', $conv->id)
            ->where(function ($q) use ($actor) {
                $q->where('sender_type', '!=', Client::class)
                  ->orWhere('sender_id', '!=', $actor->id);
            })
            ->whereNull('read_at')
            ->pluck('id')
            ->all();

        if (!empty($updatedIds)) {
            Message::whereIn('id', $updatedIds)->update(['read_at' => now()]);
        }

        ConversationParticipant::where('conversation_id', $conv->id)
            ->where('participant_type', Client::class)
            ->where('participant_id', $actor->id)
            ->update(['last_read_at' => now()]);

        if (!empty($updatedIds)) {
            $other = $conv->participants()
                ->where(function ($q) use ($actor) {
                    $q->where('participant_type', '!=', Client::class)
                      ->orWhere('participant_id', '!=', $actor->id);
                })->first();

            if ($other) {
                $senderGuard = Str::contains($other->participant_type, 'Employee') ? 'employee' : 'client';
                broadcast(new MessageRead(
                    message_ids: $updatedIds,
                    read_up_to: max($updatedIds),
                    conversation_id: $conv->id,
                    recipient_guard: 'client',
                    recipient_id: (int) $actor->id,
                    sender_guard: $senderGuard,
                    sender_id: (int) $other->participant_id
                ));
            }
        }

        return response()->json(['ok' => true, 'read_ids' => $updatedIds]);
    }

    public function ackDelivered(Request $request): JsonResponse
    {
        $actor = $this->clientOrAbort($request);
        $data  = $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'message_id'      => 'required|exists:messages,id',
        ]);

        $conv = Conversation::findOrFail($data['conversation_id']);
        abort_unless($conv->hasParticipant(Client::class, $actor->id), 403);

        $msg = Message::where('id', $data['message_id'])
            ->where('conversation_id', $conv->id)
            ->firstOrFail();

        if ($msg->sender_type !== Client::class || (int) $msg->sender_id !== (int) $actor->id) {
            if (is_null($msg->delivered_at)) {
                $msg->delivered_at = now();
                $msg->save();

                $senderGuard = Str::contains($msg->sender_type, 'Employee') ? 'employee' : 'client';
                broadcast(new MessageDelivered(
                    message_id: $msg->id,
                    conversation_id: $conv->id,
                    recipient_guard: 'client',
                    recipient_id: (int) $actor->id,
                    sender_guard: $senderGuard,
                    sender_id: (int) $msg->sender_id
                ));
            }
        }

        return response()->json(['ok' => true]);
    }

    private function pingOthers(Conversation $conv, Client $actor, Message $msg): void
    {
        $senderArr = ['id' => $actor->id, 'name' => $actor->name, 'type' => Client::class];

        $others = $conv->participants()
            ->where(function ($q) use ($actor) {
                $q->where('participant_type', '!=', Client::class)
                  ->orWhere('participant_id', '!=', $actor->id);
            })
            ->get();

        foreach ($others as $p) {
            $guard = Str::contains($p->participant_type, 'Employee') ? 'employee' : 'client';
            broadcast(new NewMessagePing(
                conversationId: $conv->id,
                body: Str::limit($msg->body, 160),
                sender: $senderArr,
                createdAtIso: optional($msg->created_at)->toISOString() ?? now()->toISOString(),
                recipientGuard: $guard,
                recipientId: (int) $p->participant_id
            ));
        }
    }

    private function formatMessage(Message $m, Client $actor): array
    {
        $att = $m->attachment_id ? $m->attachment : null;

        return [
            'id'           => $m->id,
            'body'         => $m->body,
            'kind'         => $m->kind,
            'created_at'   => optional($m->created_at)->toISOString(),
            'delivered_at' => optional($m->delivered_at)->toISOString(),
            'read_at'      => optional($m->read_at)->toISOString(),
            'mine'         => $m->sender_type === Client::class && (int) $m->sender_id === (int) $actor->id,
            'sender'       => [
                'type' => class_basename($m->sender_type),
                'id'   => $m->sender_id,
                'name' => optional($m->sender)->name,
            ],
            'attachment'   => $att ? [
                'url'  => $att->url,
                'mime' => $att->mime,
                'name' => $att->name,
                'size' => $att->size,
                'type' => $att->type,
            ] : null,
        ];
    }

    private function pairKey(int $clientId, int $employeeId): string
    {
        return collect([Client::class . ':' . $clientId, Employee::class . ':' . $employeeId])
            ->sort()->join('|');
    }

    private function clientOrAbort(Request $request): Client
    {
        $user = $request->user();
        abort_unless($user instanceof Client, 403, 'Client token required.');
        return $user;
    }
}
