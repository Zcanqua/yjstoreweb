<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserVoucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PointVoucherController extends Controller
{
    private const VOUCHERS = [
        ['name' => 'Voucher Hemat', 'points' => 50, 'discount' => 2000, 'minimum' => 20000],
        ['name' => 'Voucher Silver', 'points' => 100, 'discount' => 5000, 'minimum' => 50000],
        ['name' => 'Voucher Gold', 'points' => 200, 'discount' => 12000, 'minimum' => 100000],
        ['name' => 'Voucher Platinum', 'points' => 300, 'discount' => 20000, 'minimum' => 150000],
        ['name' => 'Voucher Eksklusif', 'points' => 500, 'discount' => 35000, 'minimum' => 250000],
    ];

    public function index(Request $request): View
    {
        return view('point-vouchers', [
            'vouchers' => self::VOUCHERS,
            'userVouchers' => UserVoucher::where('user_id', $request->user()->id)
                ->latest()
                ->get(),
        ]);
    }

    public function redeem(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'voucher' => ['required', 'integer', 'between:0,'.(count(self::VOUCHERS) - 1)],
        ]);
        $voucher = self::VOUCHERS[(int) $data['voucher']];

        DB::transaction(function () use ($request, $voucher): void {
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();

            if ($user->points < $voucher['points']) {
                throw ValidationException::withMessages([
                    'voucher' => 'Poin kamu belum cukup untuk menukar voucher ini.',
                ]);
            }

            $user->decrement('points', $voucher['points']);

            UserVoucher::create([
                'user_id' => $user->id,
                'code' => 'YJ-'.Str::upper(Str::random(12)),
                'name' => $voucher['name'],
                'points_cost' => $voucher['points'],
                'discount_amount' => $voucher['discount'],
                'minimum_purchase' => $voucher['minimum'],
            ]);
        }, 3);

        return redirect()
            ->route('points.vouchers')
            ->with('success', $voucher['name'].' berhasil ditukar. Kode voucher tersedia di daftar voucher kamu.');
    }
}
