<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\StoreSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class AdminGameController extends Controller
{
    public function index(): View
    {
        $games = Game::orderBy('name')->get();
        $globalForumIcon = StoreSetting::where('key', 'forum_global_icon')->value('value');

        return view('admin.games.index', compact('games', 'globalForumIcon'));
    }

    public function update(Request $request, Game $game)
    {
        $data = $request->validate([
            'logo' => ['nullable', File::image()->max(2 * 1024)],
            'remove_logo' => ['sometimes', 'boolean'],
        ]);

        if ($request->boolean('remove_logo') && isset($data['logo'])) {
            return back()->withErrors([
                'logo' => 'Pilih unggah logo baru atau hapus logo yang ada, bukan keduanya.',
            ]);
        }

        if (isset($data['logo'])) {
            $newLogoPath = $data['logo']->store('games', 'public');
            $oldLogoPath = $game->logo_path;
            $game->update(['logo_path' => $newLogoPath]);

            if ($oldLogoPath) {
                Storage::disk('public')->delete($oldLogoPath);
            }
        } elseif ($request->boolean('remove_logo') && $game->logo_path) {
            Storage::disk('public')->delete($game->logo_path);
            $game->update(['logo_path' => null]);
        }

        return redirect()
            ->route('admin.games.index')
            ->with('success', $request->boolean('remove_logo')
                ? 'Logo game dihapus. Ikon bawaan akan digunakan.'
                : 'Logo game berhasil diperbarui.');
    }

    public function updateGlobalForumIcon(Request $request)
    {
        $data = $request->validate([
            'icon' => ['required', File::image()->max(2 * 1024)],
        ]);

        $setting = StoreSetting::firstOrNew(['key' => 'forum_global_icon']);
        $oldIconPath = $setting->value;
        $newIconPath = $data['icon']->store('forum-icons', 'public');
        $setting->value = $newIconPath;
        $setting->save();

        if ($oldIconPath) {
            Storage::disk('public')->delete($oldIconPath);
        }

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Ikon Forum Global berhasil diperbarui.');
    }

    public function removeGlobalForumIcon()
    {
        $setting = StoreSetting::where('key', 'forum_global_icon')->first();

        if ($setting) {
            $iconPath = $setting->value;
            $setting->delete();

            if ($iconPath) {
                Storage::disk('public')->delete($iconPath);
            }
        }

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Ikon Forum Global dihapus. Ikon bawaan akan digunakan.');
    }
}
