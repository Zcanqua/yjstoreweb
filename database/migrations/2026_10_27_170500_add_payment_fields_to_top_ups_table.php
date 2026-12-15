<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('top_ups', function (Blueprint $table) {
            $table->unsignedBigInteger('amount')->default(0);
            $table->string('payment_method')->default('Midtrans');
            $table->string('payment_reference')->nullable()->unique();
            $table->text('payment_url')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('paid_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('top_ups', function (Blueprint $table) {
            $table->dropUnique(['payment_reference']);
            $table->dropColumn([
                'amount',
                'payment_method',
                'payment_reference',
                'payment_url',
                'status',
                'paid_at',
            ]);
        });
    }
};
