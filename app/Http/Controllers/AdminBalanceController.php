<?php

namespace App\Http\Controllers;

use App\Models\BalanceAdjustment;
use App\Models\TopUp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminBalanceController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query
                    ->where('role', 'user')
                    ->orWhere('id', $request->user()->id)),
            ],
            'direction' => ['required', Rule::in(['credit', 'debit'])],
            'amount' => ['required', 'integer', 'min:1', 'max:9223372036854775807'],
        ]);

        DB::transaction(function () use ($data, $request): void {
            $user = User::whereKey($data['user_id'])->lockForUpdate()->firstOrFail();
            $amount = (int) $data['amount'];

            if ($user->is($request->user()) && $data['direction'] !== 'credit') {
                throw ValidationException::withMessages([
                    'direction' => 'Akun admin sendiri hanya dapat menerima penambahan saldo.',
                ]);
            }

            if ($data['direction'] === 'credit' && $amount > PHP_INT_MAX - (int) $user->balance) {
                throw ValidationException::withMessages([
                    'amount' => 'Jumlah penambahan melebihi batas saldo yang dapat disimpan.',
                ]);
            }

            if ($data['direction'] === 'debit' && $amount > (int) $user->balance) {
                throw ValidationException::withMessages([
                    'amount' => 'Saldo pengguna tidak mencukupi untuk dikurangi sebesar nominal tersebut.',
                ]);
            }

            $user->increment(
                'balance',
                $data['direction'] === 'credit' ? $amount : -$amount
            );

            if ($data['direction'] === 'credit') {
                TopUp::create([
                    'user_id' => $user->id,
                    'amount' => $amount,
                    'payment_method' => 'Penambahan oleh Admin',
                    'payment_reference' => 'ADMIN-' . Str::uuid(),
                    'status' => 'success',
                    'paid_at' => now(),
                    'credited_by_user_id' => $request->user()->id,
                ]);

                return;
            }

            BalanceAdjustment::create([
                'user_id' => $user->id,
                'admin_id' => $request->user()->id,
                'direction' => 'debit',
                'amount' => $amount,
                'reference' => 'ADJ-' . Str::uuid(),
            ]);
        });

        return redirect()
            ->route('admin.dashboard')
            ->with('success', $data['direction'] === 'credit'
                ? ((int) $data['user_id'] === (int) $request->user()->id
                    ? 'Saldo admin berhasil ditambahkan dan tercatat di riwayat transaksi.'
                    : 'Saldo pengguna berhasil ditambahkan dan tercatat di riwayat transaksi.')
                : 'Saldo pengguna berhasil dikurangi dan tercatat di riwayat transaksi.');
    }
}
