<?php

namespace App\Services;

use App\Models\Order;
use App\Models\TopUp;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use UnexpectedValueException;

class MidtransSnapService
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'));
    }

    public function createPaymentUrl(Order|TopUp $payment, string $paymentChannel): string
    {
        $serverKey = config('services.midtrans.server_key');
        if (! filled($serverKey)) {
            throw new UnexpectedValueException('Midtrans server key belum dikonfigurasi.');
        }

        $baseUrl = config('services.midtrans.is_production')
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';

        $payment->loadMissing('user');
        $reference = $payment instanceof Order
            ? $payment->order_number
            : $payment->payment_reference;
        $amount = $payment instanceof Order ? $payment->price : $payment->amount;
        $itemName = $payment instanceof Order
            ? $payment->product_name
            : 'Isi Saldo YJ Store';
        $enabledPayments = match ($paymentChannel) {
            'ewallet' => ['gopay', 'shopeepay'],
            'qris' => ['qris'],
            'mbanking' => ['bank_transfer'],
            default => throw new UnexpectedValueException('Kanal pembayaran Midtrans tidak valid.'),
        };

        $response = Http::asJson()
            ->acceptJson()
            ->withBasicAuth($serverKey, '')
            ->timeout(15)
            ->post($baseUrl . '/snap/v1/transactions', [
                'transaction_details' => [
                    'order_id' => $reference,
                    'gross_amount' => $amount,
                ],
                'item_details' => [[
                    'id' => (string) $payment->id,
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => mb_substr($itemName, 0, 50),
                ]],
                'customer_details' => [
                    'first_name' => $payment->user->username,
                    'email' => $payment->user->email,
                    'phone' => $payment->user->phone,
                ],
                'enabled_payments' => $enabledPayments,
                'callbacks' => [
                    'finish' => $payment instanceof Order
                        ? route('pesanan.show', ['order' => $payment->id, 'payment_return' => 1])
                        : route('home'),
                ],
                'notification_url' => route('midtrans.notifications'),
            ]);

        $response->throw();
        $paymentUrl = $response->json('redirect_url');

        if (! is_string($paymentUrl) || ! str_starts_with($paymentUrl, 'https://')) {
            throw new UnexpectedValueException('Midtrans tidak mengembalikan URL pembayaran yang valid.');
        }

        return $paymentUrl;
    }
}
