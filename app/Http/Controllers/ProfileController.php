<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('akun', ['pageAppearance' => $this->accountAppearance()]);
    }

    public function profile(): View
    {
        return view('akun-profil', ['pageAppearance' => $this->accountAppearance()]);
    }

    public function favoriteGame(): View
    {
        $games = Game::where('is_active', true)->orderBy('name')->get();

        return view('akun-favorite', [
            'games' => $games,
            'pageAppearance' => $this->accountAppearance(),
        ]);
    }

    public function password(): View
    {
        return view('akun-password', ['pageAppearance' => $this->accountAppearance()]);
    }

    public function transactionPin(): View
    {
        return view('akun-pin', ['pageAppearance' => $this->accountAppearance()]);
    }

    private function accountAppearance(): Collection
    {
        return StoreSetting::whereIn('key', [
            'home_balance_card_background_color',
        ])
            ->pluck('value', 'key');
    }

    public function update(Request $request): RedirectResponse
    {
        $request->merge([
            'username' => Str::lower(trim((string) $request->input('username'))),
        ]);

        $user = $request->user();
        $data = $request->validate([
            'username' => [
                'required',
                'string',
                'min:3',
                'max:30',
                'regex:/\A[a-z0-9_-]+\z/',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_profile_photo' => ['nullable', 'boolean'],
        ]);

        $oldPhotoPath = $user->profile_photo_path;
        $uploadedPhotoPath = $request->file('profile_photo')?->store('profile-photos', 'public');
        $removePhoto = (bool) ($data['remove_profile_photo'] ?? false);
        unset($data['profile_photo'], $data['remove_profile_photo']);

        if ($uploadedPhotoPath) {
            $data['profile_photo_path'] = $uploadedPhotoPath;
        } elseif ($removePhoto) {
            $data['profile_photo_path'] = null;
        }

        try {
            $user->update($data);
        } catch (Throwable $exception) {
            if ($uploadedPhotoPath) {
                Storage::disk('public')->delete($uploadedPhotoPath);
            }

            throw $exception;
        }

        if ($oldPhotoPath && ($uploadedPhotoPath || $removePhoto) && $oldPhotoPath !== $uploadedPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()
            ->route('profile.edit')
            ->with('success', $uploadedPhotoPath || $removePhoto
                ? 'Informasi profil dan foto berhasil diperbarui.'
                : 'Informasi profil berhasil diperbarui.');
    }

    public function updateFavoriteGame(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'favorite_game' => ['nullable', 'exists:games,slug'],
        ]);

        $request->user()->update($data);

        return redirect()
            ->route('profile.favorite')
            ->with('success', 'Game favorit berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update([
            'password' => Hash::make($data['password']),
        ]);

        return redirect()
            ->route('profile.password.edit')
            ->with('success', 'Password berhasil diperbarui.');
    }

    public function updateTransactionPin(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'transaction_pin' => ['required', 'digits:6', 'confirmed'],
        ]);

        $request->user()->forceFill([
            'transaction_pin_hash' => Hash::make($data['transaction_pin']),
        ])->save();

        return redirect()
            ->route('profile.pin.edit')
            ->with('success', 'PIN transaksi berhasil diperbarui.');
    }
}
