<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\UserVoucher;
use App\Services\OrderPointsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminOrderController extends Controller
{
    public function index()
    {
        $pesanan = Order::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('pesanan'));
    }

    public function create()
    {
        $users = User::orderBy('username')->get(['id', 'username', 'email']);

        return view('admin.orders.create', compact('users'));
    }

    public function store(Request $request, OrderPointsService $pointsService)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'game_name' => ['required', 'string', 'max:100'],
            'product_name' => ['required', 'string', 'max:150'],
            'product_detail' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:1'],
            'payment_method' => [
                'required',
                Rule::in(['Saldo YJ Store', 'QRIS', 'GoPay']),
            ],
            'status' => [
                'required',
                Rule::in(['pending', 'success', 'failed', 'cancelled']),
            ],
        ]);

        $data['order_number'] = 'YJ-'.strtoupper(Str::random(10));
        $data['paid_at'] = $data['status'] === 'success' ? now() : null;

        DB::transaction(function () use ($data, $pointsService) {
            $order = Order::create($data);

            if ($order->status === 'success') {
                $pointsService->awardForSuccessfulOrder($order);
            }
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil ditambahkan.');
    }

    public function show(Order $order)
    {
        $order->load('user');

        return view('admin.orders.show', compact('order'));
    }

    public function fulfillEwallet(Order $order): RedirectResponse
    {
        abort_unless($order->game_name === 'E-Wallet', 404);

        DB::transaction(function () use ($order) {
            $lockedOrder = Order::query()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== 'success') {
                throw ValidationException::withMessages([
                    'fulfillment' => 'Top-up hanya dapat diproses setelah pembayaran terverifikasi.',
                ]);
            }

            if ($lockedOrder->fulfillment_status !== 'pending') {
                throw ValidationException::withMessages([
                    'fulfillment' => 'Top-up ini sudah diproses.',
                ]);
            }

            $lockedOrder->update([
                'fulfillment_status' => 'completed',
                'fulfilled_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Top-up E-Wallet ditandai sudah dikirim.');
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order, OrderPointsService $pointsService)
    {
        $allowedStatuses = $order->payment_method === 'Midtrans' && $order->status !== 'success'
            ? ['pending', 'failed', 'cancelled']
            : ['pending', 'success', 'failed', 'cancelled'];

        $data = $request->validate([
            'game_name' => ['required', 'string', 'max:100'],
            'product_name' => ['required', 'string', 'max:150'],
            'product_detail' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:1'],
            'payment_method' => [
                'required',
                Rule::in(['Saldo YJ Store', 'QRIS', 'GoPay', 'Midtrans']),
            ],
            'status' => [
                'required',
                Rule::in($allowedStatuses),
            ],
        ]);

        if ($order->payment_method === 'Midtrans' && $order->status === 'pending') {
            foreach (['game_name', 'product_name', 'product_detail', 'price', 'payment_method'] as $field) {
                if ((string) ($data[$field] ?? '') !== (string) ($order->{$field} ?? '')) {
                    throw ValidationException::withMessages([
                        'payment_method' => 'Detail pesanan Midtrans yang menunggu pembayaran tidak dapat diubah.',
                    ]);
                }
            }
        }

        if ($data['status'] === 'success' && $order->status !== 'success') {
            $data['paid_at'] = now();
        } elseif ($data['status'] !== 'success') {
            $data['paid_at'] = null;
        }

        DB::transaction(function () use ($order, $data, $pointsService) {
            $lockedOrder = Order::query()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $wasSuccessful = $lockedOrder->status === 'success';
            $lockedOrder->update($data);

            if (! $wasSuccessful && $lockedOrder->status === 'success') {
                UserVoucher::where('order_id', $lockedOrder->id)
                    ->whereNull('redeemed_at')
                    ->update(['redeemed_at' => now()]);
                $pointsService->awardForSuccessfulOrder($lockedOrder);
            } elseif (in_array($lockedOrder->status, ['failed', 'cancelled'], true)) {
                UserVoucher::where('order_id', $lockedOrder->id)
                    ->whereNull('redeemed_at')
                    ->update(['order_id' => null]);
            }
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }
}
