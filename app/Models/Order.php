<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'product_name',
        'game_name',
        'product_detail',
        'price',
        'subtotal',
        'discount_amount',
        'voucher_code',
        'payment_method',
        'payment_channel',
        'status',
        'paid_at',
        'payment_reference',
        'payment_url',
        'fulfillment_status',
        'fulfilled_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'subtotal' => 'integer',
            'discount_amount' => 'integer',
            'paid_at' => 'datetime',
            'points_awarded_at' => 'datetime',
            'fulfilled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function voucher(): HasOne
    {
        return $this->hasOne(UserVoucher::class);
    }
}
