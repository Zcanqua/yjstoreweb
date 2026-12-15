<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderPointsService
{
    public function awardForSuccessfulOrder(Order $order): int
    {
        return DB::transaction(function () use ($order): int {
            $lockedOrder = Order::query()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedOrder->status !== 'success'
                || $lockedOrder->game_name === 'E-Wallet'
                || $lockedOrder->points_awarded_at !== null
            ) {
                return 0;
            }

            $points = $this->pointsForPrice((int) ($lockedOrder->subtotal ?? $lockedOrder->price));

            if ($points > 0) {
                User::query()
                    ->whereKey($lockedOrder->user_id)
                    ->lockForUpdate()
                    ->firstOrFail()
                    ->increment('points', $points);
            }

            $lockedOrder->forceFill(['points_awarded_at' => now()])->save();

            return $points;
        }, 3);
    }

    public function pointsForPrice(int $price): int
    {
        return match (true) {
            $price > 100000 => 200,
            $price > 50000 => 100,
            $price > 10000 => 50,
            default => 0,
        };
    }
}
