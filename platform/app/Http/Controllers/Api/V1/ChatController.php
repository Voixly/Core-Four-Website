<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Conversation;
use App\Services\EmailThreadService;
use App\Services\LeadService;
use App\Support\GrokbotActor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $channel = $request->query('channel');
        if (! in_array($channel, ['email', 'chat'], true)) {
            $channel = null;
        }

        $conversations = Conversation::query()
            ->with('latestMessage')
            ->withCount('messages')
            ->when($channel, fn ($query) => $query->where('channel', $channel))
            ->orderByDesc('awaiting_staff')
            ->orderByDesc('last_message_at')
            ->paginate(min(100, max(1, (int) $request->query('per_page', 30))));

        return $this->ok($conversations);
    }

    public function show(Conversation $conversation): JsonResponse
    {
        $conversation->load(['messages' => fn ($query) => $query->orderBy('id'), 'lead']);

        return $this->ok($conversation);
    }

    public function reply(Request $request, Conversation $conversation, EmailThreadService $threads): JsonResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:4000']]);
        $actor = GrokbotActor::user();

        if ($conversation->isEmail()) {
            try {
                $threads->sendStaffReply($conversation, $actor, $data['body']);
            } catch (\Throwable) {
                return $this->fail('That reply was not emailed.', 502);
            }

            return $this->ok($conversation->fresh(['messages']));
        }

        $conversation->update([
            'assigned_to' => $actor?->id,
            'last_message_at' => now(),
            'status' => 'open',
        ]);
        $conversation->messages()->create([
            'sender' => 'staff',
            'user_id' => $actor?->id,
            'body' => $data['body'],
        ]);

        return $this->ok($conversation->fresh(['messages']));
    }

    public function close(Conversation $conversation): JsonResponse
    {
        $conversation->update(['status' => 'closed', 'awaiting_staff' => false]);

        return $this->ok($conversation);
    }

    public function convert(Conversation $conversation, LeadService $leads): JsonResponse
    {
        if ($conversation->lead_id) {
            return $this->ok($conversation->lead);
        }

        $conversation->loadMissing('messages');
        $transcript = $conversation->messages->map(fn ($m) => strtoupper($m->sender).': '.$m->body)->implode("\n");
        $lead = $leads->capture([
            'name' => $conversation->name ?: 'Chat visitor',
            'email' => $conversation->email,
            'phone' => $conversation->phone,
            'type' => $conversation->audience ?: 'residential',
            'source' => 'chat',
            'page_url' => $conversation->page_url,
            'notes' => $transcript,
        ], GrokbotActor::user());

        $conversation->update(['lead_id' => $lead->id, 'status' => 'closed']);

        return $this->ok($lead, 201);
    }
}
