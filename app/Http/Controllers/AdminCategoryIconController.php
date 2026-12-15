<?php

namespace App\Http\Controllers;

use App\Models\StoreSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class AdminCategoryIconController extends Controller
{
    private const CATEGORIES = [
        'games' => [
            'label' => 'Top Up Game',
            'fallback' => '🎮',
        ],
        'ewallet' => [
            'label' => 'Top Up E-Wallet',
            'fallback' => '💳',
        ],
        'limited' => [
            'label' => 'Item Limited Roblox',
            'fallback' => '💎',
        ],
    ];

    public function index(): View
    {
        $iconPaths = StoreSetting::whereIn(
            'key',
            array_map(fn (string $category) => $this->settingKey($category), array_keys(self::CATEGORIES))
        )->pluck('value', 'key');

        $categories = [];
        foreach (self::CATEGORIES as $category => $details) {
            $categories[$category] = [
                ...$details,
                'icon_path' => $iconPaths->get($this->settingKey($category)),
            ];
        }

        return view('admin.category-icons.index', compact('categories'));
    }

    public function update(Request $request, string $category)
    {
        abort_unless(array_key_exists($category, self::CATEGORIES), 404);

        $data = $request->validate([
            'icon' => ['required', File::image()->max(2 * 1024)],
        ]);

        $key = $this->settingKey($category);
        $setting = StoreSetting::firstOrNew(['key' => $key]);
        $oldIconPath = $setting->value;
        $newIconPath = $data['icon']->store('category-icons', 'public');

        $setting->value = $newIconPath;
        $setting->save();

        if ($oldIconPath) {
            Storage::disk('public')->delete($oldIconPath);
        }

        return redirect()
            ->route('admin.category-icons.index')
            ->with('success', 'Ikon kategori berhasil diperbarui.');
    }

    public function destroy(string $category)
    {
        abort_unless(array_key_exists($category, self::CATEGORIES), 404);

        $key = $this->settingKey($category);
        $setting = StoreSetting::where('key', $key)->first();

        if ($setting) {
            $iconPath = $setting->value;
            $setting->delete();

            if ($iconPath) {
                Storage::disk('public')->delete($iconPath);
            }
        }

        return redirect()
            ->route('admin.category-icons.index')
            ->with('success', 'Ikon kategori dihapus. Ikon bawaan akan digunakan.');
    }

    private function settingKey(string $category): string
    {
        return "home_category_icon_{$category}";
    }
}
