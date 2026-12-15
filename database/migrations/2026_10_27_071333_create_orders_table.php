<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('order_number')->unique();
            $table->string('product_name');
            $table->string('game_name');
            $table->string('product_detail')->nullable();

            $table->unsignedBigInteger('price');
            $table->string('payment_method')->nullable();

            $table->enum('status', [
                'pending',
                'success',
                'failed',
                'cancelled'
            ])->default('pending');

            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};