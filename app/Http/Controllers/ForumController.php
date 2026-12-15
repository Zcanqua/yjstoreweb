<?php

namespace App\Http\Controllers;

use App\Models\ForumMessage;
use App\Models\Game;
use App\Models\StoreSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ForumController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'game' => ['nullable', 'string'],
        ]);
        $games = Game::where('is_active', true)->orderBy('name')->get();
        $forumAppearance = StoreSetting::whereIn('key', [
            'forum_global_icon',
            'forum_header_color',
            'forum_category_background_color',
            'forum_category_icon_background_color',
        ])->pluck('value', 'key');
        $globalForumIcon = $forumAppearance->get('forum_global_icon');
        $requestedSlug = $data['game'] ?? null;
        $selectedGame = null;

        $categories = collect([
            (object) [
                'id' => null,
                'slug' => 'global',
                'name' => 'Semua Game',
                'description' => 'Diskusi umum untuk semua komunitas game',
                'is_global' => true,
            ],
        ])->concat($games->map(function (Game $game) {
            $game->is_global = false;

            return $game;
        }));

        if ($requestedSlug === 'global') {
            $selectedGame = $categories->firstWhere('slug', 'global');
        } elseif ($requestedSlug) {
            $selectedGame = $games->firstWhere('slug', $requestedSlug);
            abort_if(! $selectedGame, 404);
        }

        $messages = collect();
        if ($selectedGame) {
            $query = ForumMessage::query();
            $selectedGame->is_global
                ? $query->whereNull('game_id')
                : $query->where('game_id', $selectedGame->id);
            $messages = $query->with('user')
                ->latest('id')
                ->limit(100)
                ->get()
                ->reverse()
                ->values();
        }

        return view('forum', compact('categories', 'selectedGame', 'messages', 'globalForumIcon', 'forumAppearance'));
    }

    public function messages(Request $request): JsonResponse
    {
        $data = $request->validate([
            'game' => ['required', 'string'],
            'after' => ['nullable', 'integer', 'min:0'],
        ]);
        $game = $this->resolveCategory($data['game']);

        $query = ForumMessage::query();
        $game
            ? $query->where('game_id', $game->id)
            : $query->whereNull('game_id');

        $messages = $query->where('id', '>', $data['after'] ?? 0)
            ->with('user')
            ->orderBy('id')
            ->limit(100)
            ->get()
            ->map(fn (ForumMessage $message) => $this->formatMessage($message));

        return response()->json(['messages' => $messages]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'game' => ['required', 'string'],
            'message' => ['required', 'string', 'max:1000'],
        ]);
        $game = $this->resolveCategory($data['game']);

        $message = ForumMessage::create([
            'game_id' => $game?->id,
            'user_id' => $request->user()->id,
            'body' => trim($data['message']),
        ]);
        $message->load('user');

        return response()->json(['message' => $this->formatMessage($message)], 201);
    }

    private function formatMessage(ForumMessage $message): array
    {
        return [
            'id' => $message->id,
            'sender_name' => $message->user?->username ?? 'Pengguna YJ Store',
            'photo_url' => $message->user?->profile_photo_url,
            'body' => $message->body,
            'time' => $message->created_at->format('H:i'),
        ];
    }

    private function resolveCategory(string $slug): ?Game
    {
        if ($slug === 'global') {
            return null;
        }

        return Game::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
    }
}
