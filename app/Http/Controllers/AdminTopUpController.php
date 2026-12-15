<?php

namespace App\Http\Controllers;

use App\Models\TopUp;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminTopUpController extends Controller
{
    public function index(): View
    {
        $topUps = TopUp::with(['user', 'creditedBy'])
            ->latest()
            ->paginate(20);

        return view('admin.top-ups.index', compact('topUps'));
    }

    public function approve(Request $request, TopUp $topUp): RedirectResponse
    {
        DB::transaction(function () use ($request, $topUp): void {
            $lockedTopUp = TopUp::query()
                ->whereKey($topUp->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTopUp->payment_method !== 'Midtrans') {
                throw ValidationException::withMessages([
                    'approval' => 'Persetujuan manual hanya tersedia untuk top-up Midtrans.',
                ]);
            }

            if ($lockedTopUp->status !== 'pending') {
                throw ValidationException::withMessages([
                    'approval' => 'Hanya top-up berstatus menunggu yang dapat disetujui.',
                ]);
            }

            $user = User::query()
                ->whereKey($lockedTopUp->user_id)
                ->lockForUpdate()
                ->firstOrFail();
            $amount = (int) $lockedTopUp->amount;

            if ($amount <= 0 || $amount > PHP_INT_MAX - (int) $user->balance) {
                throw ValidationException::withMessages([
                    'approval' => 'Nominal top-up tidak valid atau melebihi batas saldo.',
                ]);
            }

            $user->increment('balance', $amount);
            $lockedTopUp->update([
                'status' => 'success',
                'paid_at' => now(),
                'credited_by_user_id' => $request->user()->id,
            ]);
        }, 3);

        return redirect()
            ->route('admin.top-ups.index')
            ->with('success', 'Top-up disetujui, saldo pelanggan dikreditkan, dan nama admin dicatat.');
    }

    public function updates(Request $request): JsonResponse
    {
        $data = $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $topUps = TopUp::with(['user', 'creditedBy'])
            ->latest()
            ->paginate(20, ['*'], 'page', $data['page'] ?? 1);

        return response()->json([
            'top_ups' => $topUps->getCollection()->map(fn (TopUp $topUp) => [
                'id' => $topUp->id,
                'created_at' => $topUp->created_at?->format('d/m/Y H:i') ?? '-',
                'user_name' => $topUp->user->username,
                'user_email' => $topUp->user->email,
                'reference' => $topUp->payment_reference ?? '-',
                'amount' => $topUp->amount,
                'payment_method' => $topUp->payment_method,
                'payment_channel' => $topUp->payment_channel,
                'status' => $topUp->status,
                'paid_at' => $topUp->paid_at?->format('d/m/Y H:i') ?? '-',
                'credited_by' => $topUp->creditedBy?->username ?? '—',
                'approve_url' => $topUp->payment_method === 'Midtrans' && $topUp->status === 'pending'
                    ? route('admin.top-ups.approve', $topUp, absolute: false)
                    : null,
            ]),
        ])->header('Cache-Control', 'no-store, private');
    }
}
