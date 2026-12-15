<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserVoucher extends Model
{
    protected $fillable = [
        'user_id',
        'code',
        'name',
        'points_cost',
        'discount_amount',
        'minimum_purchase',
        'order_id',
        'redeemed_at',
    ];

    protected function casts(): array
    {
        return [
            'points_cost' => 'integer',
            'discount_amount' => 'integer',
            'minimum_purchase' => 'integer',
            'redeemed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
