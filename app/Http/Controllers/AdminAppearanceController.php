<?php

namespace App\Http\Controllers;

use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;
use Throwable;

class AdminAppearanceController extends Controller
{
    private const PAGES = [
        'brand' => [
            'title' => 'Logo Website',
            'description' => 'Atur logo utama yang digunakan di seluruh halaman website.',
            'images' => [
                'logo' => ['key' => 'site_logo', 'label' => 'Logo utama website'],
            ],
            'colors' => [],
        ],
        'home' => [
            'title' => 'Tampilan Beranda',
            'description' => 'Atur warna latar kartu saldo di halaman beranda.',
            'images' => [],
            'colors' => [
                'balance_card_color' => ['key' => 'home_balance_card_background_color', 'label' => 'Warna latar kartu saldo', 'default' => '#5f6569'],
            ],
        ],
        'forum' => [
            'title' => 'Tampilan Forum',
            'description' => 'Atur warna header dan tampilan card kategori.',
            'images' => [],
            'colors' => [
                'header_color' => ['key' => 'forum_header_color', 'label' => 'Warna header forum', 'default' => '#c7192b'],
                'card_color' => ['key' => 'forum_category_background_color', 'label' => 'Warna latar card kategori', 'default' => '#ffffff'],
                'icon_color' => ['key' => 'forum_category_icon_background_color', 'label' => 'Warna latar kotak ikon kategori', 'default' => '#ffe2e5'],
            ],
        ],
        'ewallet' => [
            'title' => 'Tampilan E-Wallet',
            'description' => 'Atur logo layanan E-Wallet.',
            'images' => [
                'dana_logo' => ['key' => 'ewallet_dana_logo', 'label' => 'Logo DANA'],
                'gopay_logo' => ['key' => 'ewallet_gopay_logo', 'label' => 'Logo GoPay'],
                'ovo_logo' => ['key' => 'ewallet_ovo_logo', 'label' => 'Logo OVO'],
                'shopeepay_logo' => ['key' => 'ewallet_shopeepay_logo', 'label' => 'Logo ShopeePay'],
            ],
            'colors' => [],
        ],
    ];

    public function show(string $page): View
    {
        abort_unless(isset(self::PAGES[$page]), 404);

        $config = self::PAGES[$page];
        $keys = collect($config['images'])->pluck('key')
            ->merge(collect($config['colors'])->pluck('key'));
        $appearance = StoreSetting::whereIn('key', $keys)->pluck('value', 'key');

        return view('admin.appearance.show', compact('page', 'config', 'appearance'));
    }

    public function update(Request $request, string $page): RedirectResponse
    {
        abort_unless(isset(self::PAGES[$page]), 404);

        $config = self::PAGES[$page];
        $rules = [];
        foreach ($config['images'] as $field => $setting) {
            $rules[$field] = ['nullable', File::image()->max(5 * 1024)];
            $rules['remove_'.$field] = ['sometimes', 'boolean'];
        }
        foreach ($config['colors'] as $field => $setting) {
            $rules[$field] = ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'];
        }

        $data = $request->validate($rules);
        foreach ($config['images'] as $field => $setting) {
            if ($request->boolean('remove_'.$field) && isset($data[$field])) {
                return back()->withErrors([
                    $field => 'Pilih unggah gambar baru atau hapus gambar yang ada, bukan keduanya.',
                ]);
            }
        }

        $newPaths = [];
        $oldPaths = [];
        try {
            DB::transaction(function () use ($request, $data, $config, &$newPaths, &$oldPaths): void {
                foreach ($config['images'] as $field => $setting) {
                    $current = StoreSetting::where('key', $setting['key'])->first();

                    if (isset($data[$field])) {
                        $newPath = $data[$field]->store('appearance', 'public');
                        $newPaths[] = $newPath;
                        $oldPaths[] = $current?->value;
                        StoreSetting::updateOrCreate(
                            ['key' => $setting['key']],
                            ['value' => $newPath]
                        );
                    } elseif ($request->boolean('remove_'.$field) && $current) {
                        $oldPaths[] = $current->value;
                        $current->delete();
                    }
                }

                foreach ($config['colors'] as $field => $setting) {
                    if (isset($data[$field])) {
                        StoreSetting::updateOrCreate(
                            ['key' => $setting['key']],
                            ['value' => $data[$field]]
                        );
                    }
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($newPaths);
            throw $exception;
        }

        Storage::disk('public')->delete(array_filter($oldPaths));

        return redirect()
            ->route('admin.appearance.show', $page)
            ->with('success', $config['title'].' berhasil diperbarui.');
    }
}
