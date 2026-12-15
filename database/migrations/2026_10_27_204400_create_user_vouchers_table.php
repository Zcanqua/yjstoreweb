<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->unsignedInteger('points_cost');
            $table->unsignedBigInteger('discount_amount');
            $table->unsignedBigInteger('minimum_purchase');
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('redeemed_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'redeemed_at']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('subtotal')->nullable();
            $table->unsignedBigInteger('discount_amount')->default(0);
            $table->string('voucher_code')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'discount_amount', 'voucher_code']);
        });

        Schema::dropIfExists('user_vouchers');
    }
};
