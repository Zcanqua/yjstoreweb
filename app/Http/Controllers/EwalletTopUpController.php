<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\StoreSetting;
use App\Services\MidtransSnapService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use UnexpectedValueException;

class EwalletTopUpController extends Controller
{
    private const SERVICE_FEE = 1000;

    public function index(MidtransSnapService $midtrans): View
    {
        return view('ewallet', [
            'midtransConfigured' => $midtrans->isConfigured(),
            'pageAppearance' => StoreSetting::whereIn('key', [
                'ewallet_dana_logo',
                'ewallet_gopay_logo',
                'ewallet_ovo_logo',
                'ewallet_shopeepay_logo',
            ])->pluck('value', 'key'),
        ]);
    }

    public function preview(Request $request, MidtransSnapService $midtrans): View
    {
        $data = $request->validate([
            'wallet_name' => ['required', Rule::in(['DANA', 'GoPay', 'OVO', 'ShopeePay'])],
            'phone' => ['required', 'regex:/^08[0-9]{8,11}$/'],
            'amount' => ['required', 'integer', 'min:1000', 'max:1000000', 'multiple_of:1000'],
        ]);

        if (! $midtrans->isConfigured()) {
            throw ValidationException::withMessages([
                'payment_method' => 'Pembayaran belum aktif. Admin perlu mengatur kredensial Midtrans.',
            ]);
        }

        $total = $data['amount'] + self::SERVICE_FEE;

        return view('checkout', [
            'title' => 'Konfirmasi Top Up E-Wallet',
            'description' => 'Periksa nomor tujuan dan nominal. Setelah pembayaran terverifikasi, admin akan memproses pengiriman saldo.',
            'summary' => [
                ['Tujuan top-up', $data['wallet_name']],
                ['Nomor HP tujuan', $data['phone']],
                ['Nominal saldo', 'Rp' . number_format($data['amount'], 0, ',', '.')],
                ['Biaya layanan', 'Rp' . number_format(self::SERVICE_FEE, 0, ',', '.')],
                ['Total pembayaran', 'Rp' . number_format($total, 0, ',', '.')],
            ],
            'paymentMethod' => 'Midtrans',
            'submitUrl' => route('ewallet.checkout.store'),
            'hiddenFields' => [
                ...$data,
                'payment_method' => 'Midtrans',
            ],
        ]);
    }

    public function store(Request $request, MidtransSnapService $midtrans): RedirectResponse
    {
        $data = $request->validate([
            'wallet_name' => ['required', Rule::in(['DANA', 'GoPay', 'OVO', 'ShopeePay'])],
            'phone' => ['required', 'regex:/^08[0-9]{8,11}$/'],
            'amount' => ['required', 'integer', 'min:1000', 'max:1000000', 'multiple_of:1000'],
            'payment_method' => ['required', Rule::in(['Midtrans'])],
            'payment_channel' => ['required', Rule::in(['ewallet', 'qris', 'mbanking'])],
        ]);

        if (! $midtrans->isConfigured()) {
            throw ValidationException::withMessages([
                'payment_method' => 'Pembayaran belum aktif. Admin perlu mengatur kredensial Midtrans.',
            ]);
        }

        $reference = 'YJ-EW-' . strtoupper(Str::random(10));
        $total = $data['amount'] + self::SERVICE_FEE;
        $order = DB::transaction(fn (): Order => Order::create([
            'user_id' => $request->user()->id,
            'order_number' => $reference,
            'game_name' => 'E-Wallet',
            'product_name' => 'Top Up ' . $data['wallet_name'],
            'product_detail' => implode(' | ', [
                'Nomor HP: ' . $data['phone'],
                'Nominal saldo: Rp' . number_format($data['amount'], 0, ',', '.'),
                'Biaya layanan: Rp' . number_format(self::SERVICE_FEE, 0, ',', '.'),
            ]),
            'price' => $total,
            'payment_method' => 'Midtrans',
            'payment_channel' => $data['payment_channel'],
            'status' => 'pending',
            'fulfillment_status' => 'pending',
            'payment_reference' => $reference,
        ]));

        try {
            $paymentUrl = $midtrans->createPaymentUrl($order, $order->payment_channel);
            DB::transaction(fn () => $order->update(['payment_url' => $paymentUrl]));

            return redirect()->away($paymentUrl);
        } catch (RequestException|ConnectionException|UnexpectedValueException $exception) {
            DB::transaction(fn () => $order->update(['status' => 'failed']));
            Log::error('Midtrans E-Wallet top-up checkout creation failed.', [
                'order_number' => $reference,
                'error' => $exception->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'payment_method' => 'Pembayaran gagal dibuat. Silakan coba lagi atau hubungi admin.',
            ]);
        }
    }
}
