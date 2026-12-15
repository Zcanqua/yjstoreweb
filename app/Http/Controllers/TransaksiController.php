<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\BalanceAdjustment;
use App\Models\TopUp;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $orders = Order::where('user_id', $userId)
            ->latest()
            ->get()
            ->map(function ($order) {
                $order->jenis = 'Pembelian Game';
                $order->receipt_type = 'pesanan';
                $order->tanggal_transaksi = $order->created_at;
                $order->nominal = $order->price;

                return $order;
            });

        $topUps = TopUp::where('user_id', $userId)
            ->latest()
            ->get()
            ->map(function ($topUp) {
                $topUp->jenis = 'Isi Saldo';
                $topUp->receipt_type = 'saldo';
                $topUp->tanggal_transaksi = $topUp->created_at;
                $topUp->nominal = $topUp->amount;

                return $topUp;
            });

        $adjustments = BalanceAdjustment::where('user_id', $userId)
            ->latest()
            ->get()
            ->map(function ($adjustment) {
                $adjustment->jenis = 'Penyesuaian Saldo';
                $adjustment->receipt_type = 'penyesuaian';
                $adjustment->tanggal_transaksi = $adjustment->created_at;
                $adjustment->nominal = $adjustment->amount;
                $adjustment->status = 'success';
                $adjustment->payment_method = $adjustment->direction === 'debit'
                    ? 'Pengurangan oleh Admin'
                    : 'Penambahan oleh Admin';

                return $adjustment;
            });

        $transaksi = $orders->concat($topUps)->concat($adjustments)
            ->sortByDesc('tanggal_transaksi')
            ->values();

        return view('transaksi', compact('transaksi'));
    }

    public function receipt(Request $request, string $type, int $id)
    {
        $userId = $request->user()->id;

        $transaction = match ($type) {
            'pesanan' => Order::where('user_id', $userId)->findOrFail($id),
            'saldo' => TopUp::where('user_id', $userId)->findOrFail($id),
            'penyesuaian' => BalanceAdjustment::where('user_id', $userId)->findOrFail($id),
            default => abort(404),
        };

        $receipt = match ($type) {
            'pesanan' => [
                'title' => 'Pembelian Game',
                'reference' => $transaction->order_number,
                'date' => $transaction->created_at,
                'amount' => $transaction->price,
                'status' => $this->statusLabel($transaction->status),
                'payment_method' => $transaction->payment_method ?? 'Belum ditentukan',
                'details' => array_filter([
                    'Game' => $transaction->game_name,
                    'Paket' => $transaction->product_name,
                    'Detail akun' => $transaction->product_detail,
                    'Subtotal' => $transaction->discount_amount > 0
                        ? 'Rp'.number_format($transaction->subtotal ?? $transaction->price, 0, ',', '.')
                        : null,
                    'Voucher' => $transaction->discount_amount > 0
                        ? $transaction->voucher_code.' (−Rp'.number_format($transaction->discount_amount, 0, ',', '.').')'
                        : null,
                ], fn ($value) => $value !== null && $value !== ''),
            ],
            'saldo' => [
                'title' => 'Isi Saldo YJ Store',
                'reference' => $transaction->payment_reference ?: 'TOPUP-'.$transaction->id,
                'date' => $transaction->created_at,
                'amount' => $transaction->amount,
                'status' => $this->statusLabel($transaction->status),
                'payment_method' => $transaction->payment_method ?? 'Belum ditentukan',
                'details' => [],
            ],
            'penyesuaian' => [
                'title' => $transaction->direction === 'debit'
                    ? 'Pengurangan Saldo oleh Admin'
                    : 'Penambahan Saldo oleh Admin',
                'reference' => $transaction->reference,
                'date' => $transaction->created_at,
                'amount' => $transaction->amount,
                'status' => 'Berhasil',
                'payment_method' => $transaction->direction === 'debit'
                    ? 'Pengurangan oleh Admin'
                    : 'Penambahan oleh Admin',
                'details' => array_filter([
                    'Admin' => $transaction->admin?->username,
                ]),
            ],
        };

        return Pdf::loadView('pdf.transaksi-struk', compact('receipt'))
            ->setPaper('a4')
            ->download("struk-{$type}-{$id}.pdf");
    }

    private function statusLabel(string $status): string
    {
        return match ($status) {
            'success' => 'Berhasil',
            'pending' => 'Menunggu Pembayaran',
            'failed' => 'Gagal',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($status),
        };
    }
}