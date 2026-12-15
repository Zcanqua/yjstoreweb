<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminChatController extends Controller
{
    public function index(): View
    {
        $conversations = ChatConversation::with(['user', 'latestMessage'])
            ->withCount('messages')
            ->orderByRaw("CASE WHEN status = 'waiting' THEN 0 ELSE 1 END")
            ->orderByDesc('last_message_at')
            ->paginate(20);

        return view('admin.chats.index', compact('conversations'));
    }

    public function updates(Request $request): JsonResponse
    {
        $data = $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $conversations = ChatConversation::with(['user', 'latestMessage'])
            ->withCount('messages')
            ->orderByRaw("CASE WHEN status = 'waiting' THEN 0 ELSE 1 END")
            ->orderByDesc('last_message_at')
            ->paginate(20, ['*'], 'page', $data['page'] ?? 1);

        return response()->json([
            'conversations' => $conversations->getCollection()->map(fn (ChatConversation $conversation) => [
                'id' => $conversation->id,
                'user_name' => $conversation->user->username,
                'user_email' => $conversation->user->email,
                'messages_count' => $conversation->messages_count,
                'status' => $conversation->status,
                'last_message' => $conversation->latestMessage?->body,
                'updated' => $conversation->last_message_at?->diffForHumans() ?? 'Belum ada pesan',
                'url' => route('admin.chats.show', $conversation, absolute: false),
            ]),
        ]);
    }

    public function show(ChatConversation $conversation): View
    {
        $conversation->load(['user', 'messages.sender']);

        if ($conversation->status === 'waiting') {
            $conversation->update([
                'status' => 'active',
                'admin_id' => auth()->id(),
            ]);
        }

        return view('admin.chats.show', compact('conversation'));
    }

    public function messages(Request $request, ChatConversation $conversation): JsonResponse
    {
        $data = $request->validate([
            'after' => ['nullable', 'integer', 'min:0'],
        ]);

        $messages = $conversation->messages()
            ->with('sender')
            ->where('id', '>', $data['after'] ?? 0)
            ->orderBy('id')
            ->get()
            ->map(fn (ChatMessage $message) => $this->formatMessage($message));

        return response()->json([
            'messages' => $messages,
            'status' => $conversation->fresh()->status,
        ]);
    }

    public function reply(Request $request, ChatConversation $conversation): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $message = $conversation->messages()->create([
            'sender_id' => auth()->id(),
            'sender_type' => 'admin',
            'body' => $data['message'],
        ]);

        $conversation->update([
            'status' => 'active',
            'admin_id' => auth()->id(),
            'last_message_at' => $message->created_at,
        ]);
        $message->load('sender');

        return response()->json([
            'message' => $this->formatMessage($message),
            'status' => 'active',
        ], 201);
    }

    public function close(ChatConversation $conversation)
    {
        $conversation->update(['status' => 'closed']);

        return redirect()
            ->route('admin.chats.show', $conversation)
            ->with('success', 'Percakapan berhasil ditutup.');
    }

    private function formatMessage(ChatMessage $message): array
    {
        return [
            'id' => $message->id,
            'sender_type' => $message->sender_type,
            'sender_name' => $message->sender?->username ?? 'Admin YJ Store',
            'body' => $message->body,
            'time' => $message->created_at->format('H:i'),
        ];
    }
}
