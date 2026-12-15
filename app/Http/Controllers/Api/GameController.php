<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Game::query()->orderBy('name');
        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->string('search').'%');
        }

        $games = $query->paginate((int) $request->integer('per_page', 12));

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar game berhasil diambil.',
            'data' => $games,
        ]);
    }

    public function show(Game $game): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Detail game berhasil diambil.',
            'data' => $game,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()?->role === 'admin', 403, 'Hanya administrator yang dapat membuat game.');

        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:100', 'unique:games,slug'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'currency' => ['required', 'string', 'max:100'],
            'player_id_label' => ['required', 'string', 'max:100'],
            'secondary_id_label' => ['nullable', 'string', 'max:100'],
            'is_active' => ['boolean'],
        ]);

        $game = Game::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Game berhasil dibuat.',
            'data' => $game,
        ], 201);
    }
}
