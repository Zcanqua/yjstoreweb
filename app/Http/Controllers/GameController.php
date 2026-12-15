<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\HomeSlide;
use App\Models\Product;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(): View
    {
        $games = Game::where('is_active', true)->orderBy('name')->get();
        $slides = HomeSlide::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('game', compact('games', 'slides'));
    }

    public function topup(string $slug): View
    {
        $game = Game::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
        $productType = request()->query('type') === 'limited' && $game->slug === 'roblox'
            ? 'limited'
            : 'topup';

        $products = Product::where('game_name', $game->name)
            ->where('product_type', $productType)
            ->where('is_active', true)
            ->orderBy('price')
            ->get();
        return view('topup-game', compact('game', 'products', 'productType'));
    }

    public function limitedItems(): View
    {
        $game = Game::where('slug', 'roblox')->firstOrFail();
        $products = Product::where('game_name', $game->name)
            ->where('product_type', 'limited')
            ->where('is_active', true)
            ->orderBy('price')
            ->get();
        return view('limited', compact('game', 'products'));
    }
}
