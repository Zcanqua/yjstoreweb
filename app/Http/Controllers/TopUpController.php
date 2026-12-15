<?php

namespace App\Http\Controllers;

use App\Models\TopUp;
use App\Services\MidtransSnapService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use UnexpectedValueException;

class TopUpController extends Controller
{
    public function index(MidtransSnapService $midtrans): View
    {
        return view('saldo', [
            'midtransConfigured' => $midtrans->isConfigured(),
        ]);
    }

    public function preview(Request $request, MidtransSnapService $midtrans): View
    {
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:10000', 'max:1000000'],
        ]);

        if (! $midtrans->isConfigured()) {
            throw ValidationException::withMessages([
                'payment_method' => 'Pembayaran isi saldo belum dikonfigurasi. Hubungi admin.',
            ]);
        }

        return view('checkout', [
            'title' => 'Konfirmasi Isi Saldo',
            'description' => 'Periksa nominal isi saldo dan pilih kanal pembayaran.',
            'summary' => [
                ['Tujuan', 'Saldo YJ Store'],
                ['Nominal isi saldo', 'Rp' . number_format($data['amount'], 0, ',', '.')],
                ['Total pembayaran', 'Rp' . number_format($data['amount'], 0, ',', '.')],
            ],
            'paymentMethod' => 'Midtrans',
            'submitUrl' => route('saldo.store'),
            'hiddenFields' => [
                'amount' => $data['amount'],
                'payment_method' => 'Midtrans',
            ],
        ]);
    }

    public function store(Request $request, MidtransSnapService $midtrans): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:10000', 'max:1000000'],
            'payment_method' => ['required', Rule::in(['Midtrans'])],
            'payment_channel' => ['required', Rule::in(['ewallet', 'qris', 'mbanking'])],
        ]);

        if (! $midtrans->isConfigured()) {
            throw ValidationException::withMessages([
                'payment_method' => 'Pembayaran isi saldo belum dikonfigurasi. Hubungi admin.',
            ]);
        }

        $reference = 'YJ-SALDO-' . strtoupper(Str::random(12));
        $topUp = DB::transaction(fn (): TopUp => TopUp::create([
            'user_id' => $request->user()->id,
            'amount' => $validated['amount'],
            'payment_method' => 'Midtrans',
            'payment_channel' => $validated['payment_channel'],
            'payment_reference' => $reference,
            'status' => 'pending',
        ]));

        try {
            $paymentUrl = $midtrans->createPaymentUrl($topUp, $topUp->payment_channel);
            DB::transaction(fn () => $topUp->update(['payment_url' => $paymentUrl]));

            return redirect()->away($paymentUrl);
        } catch (RequestException|ConnectionException|UnexpectedValueException $exception) {
            DB::transaction(fn () => $topUp->update(['status' => 'failed']));
            Log::error('Midtrans wallet top-up creation failed.', [
                'payment_reference' => $reference,
                'error' => $exception->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'payment_method' => 'Pembayaran isi saldo gagal dibuat. Silakan coba lagi atau hubungi admin.',
            ]);
        }
    }
}