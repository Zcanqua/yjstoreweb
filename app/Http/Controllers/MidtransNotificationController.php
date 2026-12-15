<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\TopUp;
use App\Models\User;
use App\Models\UserVoucher;
use App\Services\OrderPointsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MidtransNotificationController extends Controller
{
    public function __invoke(Request $request, OrderPointsService $pointsService): JsonResponse
    {
        $data = $request->validate([
            'order_id' => ['required', 'string', 'max:100'],
            'status_code' => ['required', 'string', 'max:10'],
            'gross_amount' => ['required', 'numeric', 'min:0'],
            'signature_key' => ['required', 'string', 'size:128'],
            'transaction_status' => ['required', 'string', 'max:30'],
            'fraud_status' => ['nullable', 'string', 'max:30'],
        ]);

        $serverKey = config('services.midtrans.server_key');
        abort_unless(is_string($serverKey) && $serverKey !== '', 503, 'Midtrans belum dikonfigurasi.');

        $expectedSignature = hash(
            'sha512',
            $data['order_id'].$data['status_code'].$data['gross_amount'].$serverKey
        );
        abort_unless(hash_equals($expectedSignature, $data['signature_key']), 403, 'Signature not valid.');

        DB::transaction(function () use ($data, $pointsService) {
            $order = Order::where('payment_reference', $data['order_id'])
                ->lockForUpdate()
                ->first();

            if ($order) {
                abort_unless($order->payment_method === 'Midtrans', 422, 'Invalid payment method.');
                abort_unless((float) $data['gross_amount'] === (float) $order->price, 422, 'Invalid payment amount.');

                $status = $this->mapStatus($data['transaction_status'], $data['fraud_status'] ?? null, $order->status);
                $order->update([
                    'status' => $status,
                    'paid_at' => $status === 'success' ? ($order->paid_at ?? now()) : null,
                ]);

                if ($status === 'success') {
                    UserVoucher::where('order_id', $order->id)
                        ->whereNull('redeemed_at')
                        ->update(['redeemed_at' => now()]);
                } elseif (in_array($status, ['failed', 'cancelled'], true)) {
                    UserVoucher::where('order_id', $order->id)
                        ->whereNull('redeemed_at')
                        ->update(['order_id' => null]);
                }

                if ($status === 'success') {
                    $pointsService->awardForSuccessfulOrder($order);
                }

                return;
            }

            $topUp = TopUp::where('payment_reference', $data['order_id'])
                ->lockForUpdate()
                ->firstOrFail();
            abort_unless((float) $data['gross_amount'] === (float) $topUp->amount, 422, 'Invalid payment amount.');

            $status = $this->mapStatus($data['transaction_status'], $data['fraud_status'] ?? null, $topUp->status);
            if ($status === 'success' && $topUp->status !== 'success') {
                User::whereKey($topUp->user_id)->lockForUpdate()->firstOrFail()
                    ->increment('balance', $topUp->amount);
            }

            $topUp->update([
                'status' => $status,
                'paid_at' => $status === 'success' ? ($topUp->paid_at ?? now()) : null,
            ]);
        }, 3);

        return response()->json(['message' => 'Notification processed.']);
    }

    private function mapStatus(string $transactionStatus, ?string $fraudStatus, string $currentStatus): string
    {
        if (in_array($currentStatus, ['success', 'failed', 'cancelled'], true)) {
            return $currentStatus;
        }

        return match ($transactionStatus) {
            'settlement' => 'success',
            'capture' => $fraudStatus === 'accept' ? 'success' : 'pending',
            'pending' => 'pending',
            'deny', 'expire' => 'failed',
            'cancel' => 'cancelled',
            default => $currentStatus,
        };
    }
}
