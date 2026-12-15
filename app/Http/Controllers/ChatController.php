<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(): View
    {
        $conversation = ChatConversation::where('user_id', auth()->id())
            ->with(['messages' => fn ($query) => $query->with('sender')->orderBy('id')])
            ->first();
        return view('chat', compact('conversation'));
    }

    public function messages(Request $request): JsonResponse
    {
        $data = $request->validate([
            'after' => ['nullable', 'integer', 'min:0'],
        ]);

        $conversation = ChatConversation::where('user_id', auth()->id())->first();
        $messages = $conversation
            ? $conversation->messages()
                ->with('sender')
                ->where('id', '>', $data['after'] ?? 0)
                ->orderBy('id')
                ->get()
                ->map(fn (ChatMessage $message) => $this->formatMessage($message))
            : collect();

        return response()->json([
            'messages' => $messages,
            'status' => $conversation?->status ?? 'open',
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $conversation = ChatConversation::firstOrCreate(
            ['user_id' => auth()->id()],
            ['status' => 'waiting']
        );

        $asksForAdmin = preg_match(
            '/\b(admin|cs|customer service|petugas|operator|manusia|hubungkan|sambungkan)\b/ui',
            $data['message']
        ) === 1;

        if ($asksForAdmin || $conversation->status === 'closed') {
            $conversation->status = 'waiting';
            $conversation->admin_id = null;
        }

        $message = $conversation->messages()->create([
            'sender_id' => auth()->id(),
            'sender_type' => 'user',
            'body' => $data['message'],
        ]);

        $conversation->last_message_at = $message->created_at;
        $conversation->save();
        $message->load('sender');

        return response()->json([
            'message' => $this->formatMessage($message),
            'status' => $conversation->status,
        ], 201);
    }

    private function formatMessage(ChatMessage $message): array
    {
        return [
            'id' => $message->id,
            'sender_type' => $message->sender_type,
            'sender_name' => $message->sender?->username
                ?? ($message->sender_type === 'admin' ? 'Admin YJ Store' : 'YJ Store'),
            'photo_url' => $message->sender?->profile_photo_url,
            'body' => $message->body,
            'time' => $message->created_at->format('H:i'),
        ];
    }
}
