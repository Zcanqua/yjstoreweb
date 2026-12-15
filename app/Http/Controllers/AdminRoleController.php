<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminRoleController extends Controller
{
    public function index(): View
    {
        $users = User::orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('username')
            ->paginate(20);

        return view('admin.roles.index', compact('users'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['admin', 'user'])],
        ]);

        $newRole = $data['role'];
        $currentUserId = $request->user()->id;
        $error = DB::transaction(function () use ($user, $newRole, $currentUserId): ?string {
            $lockedUsers = User::orderBy('id')
                ->lockForUpdate()
                ->get(['id', 'role', 'is_banned']);
            $lockedTarget = $lockedUsers->firstWhere('id', $user->id);

            if (!$lockedTarget) {
                return 'Pengguna tidak ditemukan.';
            }

            if ($lockedTarget->role === $newRole) {
                return null;
            }

            if ($newRole === 'user') {
                if ($user->id === $currentUserId) {
                    return 'Anda tidak dapat menurunkan role akun yang sedang digunakan.';
                }

                if ($lockedUsers->where('role', 'admin')->count() <= 1) {
                    return 'Role admin terakhir tidak dapat dihapus.';
                }
            }

            if ($newRole === 'admin' && $lockedTarget->is_banned) {
                return 'Akun yang diblokir tidak dapat dijadikan admin.';
            }

            User::whereKey($user->id)->update(['role' => $newRole]);

            return null;
        });

        if ($error) {
            return back()->withErrors(['role' => $error]);
        }

        return redirect()
            ->route('admin.roles.index')
            ->with('success', $newRole === 'admin'
                ? "Role admin berhasil diberikan kepada {$user->username}."
                : "Role admin berhasil dicabut dari {$user->username}.");
    }

    public function ban(Request $request, User $user): RedirectResponse
    {
        $error = DB::transaction(function () use ($request, $user): ?string {
            $target = User::whereKey($user->id)->lockForUpdate()->first();

            if (! $target) {
                return 'Pengguna tidak ditemukan.';
            }

            if ($target->id === $request->user()->id) {
                return 'Anda tidak dapat memblokir akun sendiri.';
            }

            if ($target->role === 'admin') {
                return 'Akun admin tidak dapat diblokir melalui halaman ini.';
            }

            $target->is_banned = true;
            $target->save();

            return null;
        });

        if ($error) {
            return back()->withErrors(['user' => $error]);
        }

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Akun {$user->username} berhasil diblokir.");
    }

    public function unban(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id || $user->role === 'admin') {
            return back()->withErrors([
                'user' => 'Blokir hanya dapat dibuka untuk akun pengguna biasa.',
            ]);
        }

        $user->is_banned = false;
        $user->save();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Blokir akun {$user->username} berhasil dibuka.");
    }
}
