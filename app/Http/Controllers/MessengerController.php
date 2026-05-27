<?php

namespace App\Http\Controllers;
use App\Events\MessageSent;
use App\Events\NewMessagePing;
use App\Events\MessageDelivered;
use App\Events\MessageRead;
use Illuminate\Support\Str;
use App\Models\Client;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\Employee;
use App\Models\Message;
use App\Models\Attachment;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;


class MessengerController extends Controller
{
    /*
    public function index()
    {
        $actor = $this->actorOrAbort();

        // Contacts = opposite party
        $contacts = $actor instanceof Employee
            ? Client::orderBy('name')->get(['id','name','email'])
            : Employee::orderBy('name')->get(['id','name','email']);

        return view('messenger.index', compact('contacts', 'actor'));
    }
    */
    
    public function index()
    {
        $actor = $this->actorOrAbort();
    
        $isEmp = $actor instanceof Employee;
        $contacts = $isEmp
            ? Client::orderBy('name')->get(['id','name','email'])
            : Employee::orderBy('name')->get(['id','name','email']);
    
        // attach unread_count
        $contacts = $contacts->map(function($c) use ($actor) {
            $actorKey  = get_class($actor).':'.$actor->getKey();
            $targetKey = ( $actor instanceof \App\Models\Employee
                          ? \App\Models\Client::class
                          : \App\Models\Employee::class ) .':'.$c->id;
            $pair = collect([$actorKey,$targetKey])->sort()->join('|');
    
            $conv = Conversation::where('pair_key',$pair)->first();
    
            $unread = 0;
            if ($conv) {
                // last_read_at for this actor
                $me = ConversationParticipant::where('conversation_id',$conv->id)
                    ->where('participant_type', get_class($actor))
                    ->where('participant_id', $actor->getKey())
                    ->first();
    
                $q = Message::where('conversation_id',$conv->id)
                    ->where(function($q) use ($actor){
                        $q->where('sender_type','!=', get_class($actor))
                          ->orWhere('sender_id','!=', $actor->getKey());
                    });
                if ($me && $me->last_read_at) {
                    $q->where('created_at','>', $me->last_read_at);
                }
                $unread = $q->count();
            }
    
            $c->unread_count = $unread;
            $c->conversation_id = $conv?->id;
            return $c;
        });
    
        return view('messenger.index', compact('contacts','actor'));
    }
    
    /*
    public function open(Request $req)
    {
        $actor = $this->actorOrAbort();
        $req->validate([
            'target_type' => 'required|in:client,employee',
            'target_id'   => 'required|integer',
        ]);

        $target = $req->input('target_type') === 'client'
            ? Client::findOrFail($req->input('target_id'))
            : Employee::findOrFail($req->input('target_id'));

        // Deterministic 1:1 conversation (prevents duplicates)
        $actorKey  = get_class($actor).':'.$actor->getKey();
        $targetKey = get_class($target).':'.$target->getKey();
        $pair = collect([$actorKey, $targetKey])->sort()->join('|');

        $conv = Conversation::where('pair_key', $pair)->first();
        if (!$conv) {
            $conv = Conversation::create(['pair_key' => $pair]);
            ConversationParticipant::create([
                'conversation_id' => $conv->id,
                'participant_type' => get_class($actor),
                'participant_id' => $actor->getKey(),
            ]);
            ConversationParticipant::create([
                'conversation_id' => $conv->id,
                'participant_type' => get_class($target),
                'participant_id' => $target->getKey(),
            ]);
        }
        return response()->json([
          'conversation_id' => $conv->id,
          'messages' => $conv->messages()->with('sender:id,name')->get()->map(function ($m) {
              return [
                  'id'          => $m->id,
                  'body'        => $m->body,
                  'created_at'  => $m->created_at->toDateTimeString(),
                  'delivered_at'=> $m->delivered_at ? $m->delivered_at->toDateTimeString() : null,
                  'read_at'     => $m->read_at ? $m->read_at->toDateTimeString() : null,
                  'sender'      => [
                      'type' => class_basename($m->sender_type),
                      'id'   => $m->sender_id,
                      'name' => optional($m->sender)->name,
                  ],
              ];
          }),
        ]);

    }
    */
    
    public function open(Request $req)
    {
        $actor = $this->actorOrAbort();
        $req->validate([
            'target_type' => 'required|in:client,employee',
            'target_id'   => 'required|integer',
        ]);
    
        $target = $req->input('target_type') === 'client'
            ? Client::findOrFail($req->input('target_id'))
            : Employee::findOrFail($req->input('target_id'));
    
        $pair = collect([get_class($actor).':'.$actor->id, get_class($target).':'.$target->id])->sort()->join('|');
        $conv = Conversation::firstOrCreate(['pair_key' => $pair], []);
    
        // ensure participants exist ... (as you already had)
    
        return response()->json([
            'conversation_id' => $conv->id,
            'messages' => $conv->messages()->with('sender:id,name')->get()->map(function($m){
                return [
                    'id'           => $m->id,
                    'body'         => $m->body,
                    'created_at'   => $m->created_at->toDateTimeString(),
                    'delivered_at' => $m->delivered_at?->toDateTimeString(),
                    'read_at'      => $m->read_at?->toDateTimeString(),
                    'sender'       => [
                        'type' => class_basename($m->sender_type),
                        'id'   => $m->sender_id,
                        'name' => optional($m->sender)->name,
                    ],
                    'attachment'   => $m->attachment_path ? [
                        'url'  => \Storage::disk('public')->url($m->attachment_path),
                        'mime' => $m->attachment_mime,
                        'name' => $m->attachment_name,
                        'size' => $m->attachment_size,
                    ] : null,
                ];
            }),
        ]);
    }


    
    
    /*
    public function send(Request $req)
    {
        $actor = $this->actorOrAbort();
        $data = $req->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'body' => 'required|string',
        ]);

        $conv = Conversation::findOrFail($data['conversation_id']);
        abort_unless($conv->hasParticipant(get_class($actor), $actor->getKey()), 403);

        $msg = Message::create([
            'conversation_id' => $conv->id,
            'sender_type' => get_class($actor),
            'sender_id' => $actor->getKey(),
            'body' => $data['body'],
        ]);
        
        \Log::info('BROADCAST MESSAGE', [
              'conversation_id' => $msg->conversation_id,
              'msg_id' => $msg->id,
              'sender' => class_basename($msg->sender_type).'#'.$msg->sender_id,
            ]);


        broadcast(new MessageSent($msg))->toOthers();

        return response()->json([
            'ok' => true,
            'message' => [
                'id' => $msg->id,
                'body' => $msg->body,
                'created_at' => $msg->created_at->toDateTimeString(),
                'sender' => [
                    'type' => class_basename($msg->sender_type),
                    'id' => $msg->sender_id,
                    'name' => optional($msg->sender)->name,
                ],
            ],
        ]);
    }
    */
    
    /*
    public function send(Request $req)
    {
        $actor = $this->actorOrAbort(); // returns logged-in Employee|Client
    
        $data = $req->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'body'            => 'required|string',
        ]);
    
        $conv = Conversation::findOrFail($data['conversation_id']);
    
        // Security: only participants can post
        abort_unless($conv->hasParticipant(get_class($actor), $actor->getKey()), 403);
    
        // 1) Save message
        $msg = Message::create([
            'conversation_id' => $conv->id,
            'sender_type'     => get_class($actor),
            'sender_id'       => $actor->getKey(),
            'body'            => $data['body'],
        ]);
    
        // 2) Broadcast to the open thread (other tabs of same conversation)
        broadcast(new MessageSent($msg))->toOthers();
    
        // 3) Per-user pings for ALL OTHER participants (different chats)
        $senderType = get_class($actor); // App\Models\Employee or App\Models\Client
        $senderArr  = [
            'id'   => $actor->getKey(),
            'name' => $actor->name,
            'type' => $senderType,
        ];
        

        // if you have a participants() relation on Conversation:
        $others = $conv->participants()
            ->where(function ($q) use ($actor, $senderType) {
                $q->where('participant_type', '!=', $senderType)
                  ->orWhere('participant_id', '!=', $actor->getKey());
            })
            ->get();
    
        foreach ($others as $p) {
            // map participant_type => guard
            $guard = str_contains($p->participant_type, 'Employee') ? 'employee' : 'client';
    
            broadcast(new NewMessagePing(
                conversationId: $conv->id,
                body: Str::limit($msg->body, 160),
                sender: $senderArr,
                createdAtIso: $msg->created_at?->toISOString() ?? now()->toISOString(),
                recipientGuard: $guard,
                recipientId: (int) $p->participant_id
            ));
        }
    
        // 4) Response for your UI
        return response()->json([
            'ok' => true,
              'message' => [
                'id'         => $msg->id,
                'body'       => $msg->body,
                'created_at' => $msg->created_at->toDateTimeString(),
                'delivered_at' => $msg->delivered_at,
                'read_at'      => $msg->read_at,
                'sender'     => [
                  'type' => class_basename($msg->sender_type),
                  'id'   => $msg->sender_id,
                  'name' => optional($msg->sender)->name,
                ],
            ],
        ]);

        
    }
    */
    
    public function send(Request $req)
    {
        $actor = $this->actorOrAbort();
    
        $data = $req->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'body'            => 'nullable|string',
            'file'            => 'nullable|file|max:20480', // 20 MB (adjust)
        ]);
    
        $conv = Conversation::findOrFail($data['conversation_id']);
        abort_unless($conv->hasParticipant(get_class($actor), $actor->getKey()), 403);
    
        // defaults
        $attachmentPath = null; $attachmentMime = null; $attachmentName = null; $attachmentSize = null;
    
        if ($req->hasFile('file')) {
            // public disk; storage:link must be done once
            $attachmentPath = $req->file('file')->store("conversations/{$conv->id}", 'public');
            $attachmentMime = $req->file('file')->getMimeType();
            $attachmentName = $req->file('file')->getClientOriginalName();
            $attachmentSize = $req->file('file')->getSize();
        }
    
        $msg = Message::create([
            'conversation_id'  => $conv->id,
            'sender_type'      => get_class($actor),
            'sender_id'        => $actor->getKey(),
            'body'             => $data['body'] ?? ($attachmentName ?: ''),
    
            'attachment_path'  => $attachmentPath,
            'attachment_mime'  => $attachmentMime,
            'attachment_name'  => $attachmentName,
            'attachment_size'  => $attachmentSize,
        ]);
    
        broadcast(new MessageSent($msg))->toOthers();
    
        // ping code ... (unchanged)
    
        return response()->json([
            'ok'      => true,
            'message' => [
                'id'           => $msg->id,
                'body'         => $msg->body,
                'created_at'   => $msg->created_at->toDateTimeString(),
                'delivered_at' => $msg->delivered_at,
                'read_at'      => $msg->read_at,
                'sender'       => [
                    'type' => class_basename($msg->sender_type),
                    'id'   => $msg->sender_id,
                    'name' => optional($msg->sender)->name,
                ],
                'attachment'   => $msg->attachment_path ? [
                    'url'  => Storage::disk('public')->url($msg->attachment_path), // 👉 https://…/storage/…
                    'mime' => $msg->attachment_mime,
                    'name' => $msg->attachment_name,
                    'size' => $msg->attachment_size,
                ] : null,
            ],
        ]);
    }


    private function actorOrAbort()
    {
        if (Auth::guard('employee')->check()) return Auth::guard('employee')->user();
        if (Auth::guard('client')->check())   return Auth::guard('client')->user();
        abort(401, 'Login required (employee or client).');
    }
    
    public function ackDelivered(Request $req)
    {
        $actor = $this->actorOrAbort();
        $data = $req->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'message_id'      => 'required|exists:messages,id',
        ]);
    
        $conv = Conversation::findOrFail($data['conversation_id']);
        abort_unless($conv->hasParticipant(get_class($actor), $actor->getKey()), 403);
    
        $msg = Message::where('id',$data['message_id'])
            ->where('conversation_id',$conv->id)
            ->firstOrFail();
    
        // mark delivered only if the receiver is NOT the sender
        if ($msg->sender_type !== get_class($actor) || (int)$msg->sender_id !== (int)$actor->getKey()) {
            $msg->delivered_at = now();
            $msg->save();
    
            // broadcast back to sender
            $senderGuard = str_contains($msg->sender_type,'Employee') ? 'employee' : 'client';
            $recipientGuard = auth('employee')->check() ? 'employee' : 'client';
    
            broadcast(new MessageDelivered(
                message_id: $msg->id,
                conversation_id: $conv->id,
                recipient_guard: $recipientGuard,
                recipient_id: (int)$actor->getKey(),
                sender_guard: $senderGuard,
                sender_id: (int)$msg->sender_id
            ));
        }
    
        return response()->json(['ok'=>true]);
    }
    
    public function markRead(Request $req)
    {
        $actor = $this->actorOrAbort();
        $data = $req->validate([
            'conversation_id' => 'required|exists:conversations,id',
        ]);
    
        $conv = Conversation::findOrFail($data['conversation_id']);
        abort_unless($conv->hasParticipant(get_class($actor), $actor->getKey()), 403);
    
        // messages from the OTHER user → set read_at = now()
        $updatedIds = Message::where('conversation_id', $conv->id)
            ->where(function($q) use ($actor){
                $q->where('sender_type','!=', get_class($actor))
                  ->orWhere('sender_id','!=', $actor->getKey());
            })
            ->whereNull('read_at')
            ->pluck('id')
            ->all();
    
        if (!empty($updatedIds)) {
            Message::whereIn('id',$updatedIds)->update(['read_at'=>now()]);
        }
    
        // update last_read_at for unread counts
        ConversationParticipant::where('conversation_id',$conv->id)
            ->where('participant_type', get_class($actor))
            ->where('participant_id', $actor->getKey())
            ->update(['last_read_at'=>now()]);
    
        // broadcast read receipt back to sender(s)
        if (!empty($updatedIds)) {
            // find other participant to target
            $other = $conv->participants()
                ->where(function($q) use ($actor){
                    $q->where('participant_type','!=', get_class($actor))
                      ->orWhere('participant_id','!=', $actor->getKey());
                })->first();
    
            if ($other) {
                $senderGuard = str_contains($other->participant_type,'Employee') ? 'employee' : 'client';
                $recipientGuard = auth('employee')->check() ? 'employee' : 'client';
    
                broadcast(new MessageRead(
                    message_ids: $updatedIds,
                    read_up_to: max($updatedIds),
                    conversation_id: $conv->id,
                    recipient_guard: $recipientGuard,
                    recipient_id: (int)$actor->getKey(),
                    sender_guard: $senderGuard,
                    sender_id: (int)$other->participant_id
                ));
            }
        }
    
        return response()->json(['ok'=>true,'read_ids'=>$updatedIds]);
    }
    
    public function upload(Request $req)
    {
        $actor = $this->actorOrAbort();
    
        $req->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'file'            => 'required|file|max:10240', // 10MB demo
            'type'            => 'required|in:image,file,audio',
            'duration_ms'     => 'nullable|integer',        // for audio
        ]);
    
        $conv = Conversation::findOrFail($req->conversation_id);
        abort_unless($conv->hasParticipant(get_class($actor), $actor->getKey()), 403);
    
        $file = $req->file('file');
        $path = $file->store("conversations/{$conv->id}", 'public');
    
        $att = Attachment::create([
            'conversation_id' => $conv->id,
            'uploader_type'   => get_class($actor),
            'uploader_id'     => $actor->getKey(),
            'type'            => $req->type,
            'disk'            => 'public',
            'path'            => $path,
            'name'            => $file->getClientOriginalName(),
            'mime'            => $file->getClientMimeType(),
            'size'            => $file->getSize(),
            'duration_ms'     => $req->duration_ms,
        ]);
    
        // Optional: directly create a message for this attachment
        $msg = Message::create([
            'conversation_id' => $conv->id,
            'sender_type'     => get_class($actor),
            'sender_id'       => $actor->getKey(),
            'body'            => $att->name,
            'kind'            => $att->type,   // image|file|audio
            'attachment_id'   => $att->id,
        ]);
    
        broadcast(new MessageSent($msg))->toOthers();
    
        return response()->json([
            'ok' => true,
            'attachment' => $att->toArray(),
            'message' => [
                'id'            => $msg->id,
                'body'          => $msg->body,
                'kind'          => $msg->kind,
                'attachment_id' => $msg->attachment_id,
                'created_at'    => $msg->created_at->toDateTimeString(),
                'sender'        => [
                    'type' => class_basename($msg->sender_type),
                    'id'   => $msg->sender_id,
                    'name' => optional($msg->sender)->name,
                ],
                // keep your delivered/read fields as before
                'delivered_at'  => $msg->delivered_at,
                'read_at'       => $msg->read_at,
                // include attachment meta to avoid another fetch
                'attachment'    => $att->toArray() + ['url' => $att->url],
            ],
        ]);
    }
}

?>