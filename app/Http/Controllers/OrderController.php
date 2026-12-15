<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\UserVoucher;
use App\Services\MidtransSnapService;
use App\Services\OrderPointsService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use UnexpectedValueException;

class OrderController extends Controller
{
    public function preview(Request $request, MidtransSnapService $midtrans): View|RedirectResponse
    {
        if ($request->isMethod('GET')) {
            $checkout = $request->session()->get('checkout_preview');

            if (! is_array($checkout) || ($checkout['user_id'] ?? null) !== $request->user()->id) {
                return redirect()
                    ->route('game')
                    ->with('error', 'Pilih produk terlebih dahulu untuk melanjutkan checkout.');
            }

            $data = $checkout['data'];
        } else {
            $data = $request->validate([
                'game_slug' => [
                    'required',
                    'string',
                    Rule::exists('games', 'slug')->where('is_active', true),
                ],
                'product_type' => ['required', Rule::in(['topup', 'limited'])],
                'product_id' => ['required', 'integer'],
                'player_id' => ['required', 'string', 'max:80'],
                'secondary_id' => ['nullable', 'string', 'max:80'],
                'payment_method' => ['required', Rule::in(['Saldo YJ Store', 'Midtrans'])],
            ]);

            $request->session()->put('checkout_preview', [
                'user_id' => $request->user()->id,
                'data' => $data,
            ]);
        }

        $game = Game::where('slug', $data['game_slug'])
            ->where('is_active', true)
            ->firstOrFail();

        if ($data['product_type'] === 'limited' && $game->slug !== 'roblox') {
            throw ValidationException::withMessages([
                'product_id' => 'Item limited hanya tersedia untuk Roblox.',
            ]);
        }

        $product = Product::whereKey($data['product_id'])
            ->where('game_name', $game->name)
            ->where('product_type', $data['product_type'])
            ->where('is_active', true)
            ->firstOrFail();

        if ($data['payment_method'] === 'Saldo YJ Store') {
            if (! $request->user()->transaction_pin_hash) {
                throw ValidationException::withMessages([
                    'payment_method' => 'Atur PIN transaksi terlebih dahulu dari halaman akun.',
                ]);
            }

        } elseif (! $midtrans->isConfigured()) {
            throw ValidationException::withMessages([
                'payment_method' => 'Pembayaran online belum dikonfigurasi. Hubungi admin atau gunakan saldo.',
            ]);
        }

        return view('checkout', [
            'title' => 'Konfirmasi Pesanan',
            'description' => 'Periksa data akun dan pilih metode pembayaran sebelum membuat pesanan.',
            'summary' => [
                ['Produk', $product->product_name],
                ['Game', $game->name],
                [$game->player_id_label, $data['player_id']],
                ...($game->secondary_id_label && filled($data['secondary_id'] ?? null)
                    ? [[$game->secondary_id_label, $data['secondary_id']]]
                    : []),
                ['Subtotal', 'Rp'.number_format($product->price, 0, ',', '.')],
            ],
            'subtotal' => (int) $product->price,
            'availableVouchers' => UserVoucher::where('user_id', $request->user()->id)
                ->whereNull('order_id')
                ->whereNull('redeemed_at')
                ->orderBy('minimum_purchase')
                ->get(),
            'paymentMethod' => $data['payment_method'],
            'submitUrl' => route('checkout.store'),
            'hiddenFields' => $data,
        ]);
    }

    public function store(
        Request $request,
        MidtransSnapService $midtrans,
        OrderPointsService $pointsService
    ): RedirectResponse {
        $gameSlug = $request->input('game_slug');
        $playerIdRule = $gameSlug === 'roblox'
            ? 'regex:/^[A-Za-z0-9_]{3,20}$/'
            : 'regex:/^[0-9]+$/';
        $secondaryIdRule = $gameSlug === 'genshin-impact'
            ? Rule::in(['Asia', 'America', 'Europe', 'TW, HK, MO'])
            : 'regex:/^[0-9]+$/';

        $data = $request->validate([
            'game_slug' => [
                'required',
                'string',
                Rule::exists('games', 'slug')->where('is_active', true),
            ],
            'product_type' => ['required', Rule::in(['topup', 'limited'])],
            'product_id' => ['required', 'integer'],
            'player_id' => ['required', 'string', 'max:80', $playerIdRule],
            'secondary_id' => [
                Rule::requiredIf(in_array($request->input('game_slug'), ['mobile-legends', 'genshin-impact'], true)),
                'nullable',
                'string',
                'max:80',
                $secondaryIdRule,
            ],
            'payment_method' => ['required', Rule::in(['Saldo YJ Store', 'Midtrans'])],
            'payment_channel' => [
                Rule::requiredIf($request->input('payment_method') === 'Midtrans'),
                'nullable',
                Rule::in(['ewallet', 'qris', 'mbanking']),
            ],
            'voucher_code' => ['nullable', 'string', 'max:30'],
            'transaction_pin' => [
                Rule::requiredIf($request->input('payment_method') === 'Saldo YJ Store'),
                'nullable',
                'digits:6',
            ],
        ]);

        if ($data['payment_method'] === 'Midtrans' && ! $midtrans->isConfigured()) {
            throw ValidationException::withMessages([
                'payment_method' => 'Pembayaran Midtrans belum dikonfigurasi. Hubungi admin atau gunakan saldo.',
            ]);
        }

        $result = DB::transaction(function () use ($data, $pointsService) {
            $game = Game::where('slug', $data['game_slug'])
                ->where('is_active', true)
                ->firstOrFail();

            if ($data['product_type'] === 'limited' && $game->slug !== 'roblox') {
                throw ValidationException::withMessages([
                    'product_id' => 'Item limited hanya tersedia untuk Roblox.',
                ]);
            }

            $product = Product::whereKey($data['product_id'])
                ->where('game_name', $game->name)
                ->where('product_type', $data['product_type'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->firstOrFail();

            $user = User::whereKey(auth()->id())
                ->lockForUpdate()
                ->firstOrFail();

            $voucher = null;
            $discountAmount = 0;
            if (filled($data['voucher_code'] ?? null)) {
                $voucher = UserVoucher::where('user_id', $user->id)
                    ->where('code', strtoupper($data['voucher_code']))
                    ->lockForUpdate()
                    ->first();

                if (! $voucher || $voucher->order_id || $voucher->redeemed_at) {
                    throw ValidationException::withMessages([
                        'voucher_code' => 'Voucher tidak valid atau sudah digunakan.',
                    ]);
                }

                if ($product->price < $voucher->minimum_purchase) {
                    throw ValidationException::withMessages([
                        'voucher_code' => 'Subtotal belum memenuhi minimal belanja voucher.',
                    ]);
                }

                $discountAmount = min((int) $voucher->discount_amount, (int) $product->price);
            }
            $payableAmount = (int) $product->price - $discountAmount;

            if ($data['payment_method'] === 'Saldo YJ Store') {
                if (! $user->transaction_pin_hash) {
                    throw ValidationException::withMessages([
                        'transaction_pin' => 'Atur PIN transaksi terlebih dahulu dari halaman akun.',
                    ]);
                }

                if (! Hash::check($data['transaction_pin'], $user->transaction_pin_hash)) {
                    throw ValidationException::withMessages([
                        'transaction_pin' => 'PIN transaksi salah.',
                    ]);
                }

                if ($user->balance < $payableAmount) {
                    throw ValidationException::withMessages([
                        'payment_method' => 'Saldo tidak mencukupi. Silakan isi saldo terlebih dahulu.',
                    ]);
                }

                $user->balance -= $payableAmount;
                $user->save();
            }

            $details = $game->player_id_label.': '.$data['player_id'];
            if ($game->secondary_id_label && filled($data['secondary_id'] ?? null)) {
                $details .= ' | '.$game->secondary_id_label.': '.$data['secondary_id'];
            }

            $orderNumber = 'YJ-'.strtoupper(Str::random(10));

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $orderNumber,
                'game_name' => $game->name,
                'product_name' => $product->product_name,
                'product_detail' => $details,
                'price' => $payableAmount,
                'subtotal' => $product->price,
                'discount_amount' => $discountAmount,
                'voucher_code' => $voucher?->code,
                'payment_method' => $data['payment_method'],
                'payment_channel' => $data['payment_channel'] ?? null,
                'status' => $data['payment_method'] === 'Saldo YJ Store' ? 'success' : 'pending',
                'paid_at' => $data['payment_method'] === 'Saldo YJ Store' ? now() : null,
                'payment_reference' => $data['payment_method'] === 'Midtrans' ? $orderNumber : null,
            ]);

            if ($voucher) {
                $voucher->update([
                    'order_id' => $order->id,
                    'redeemed_at' => $order->status === 'success' ? now() : null,
                ]);
            }

            $pointsAwarded = $order->status === 'success'
                ? $pointsService->awardForSuccessfulOrder($order)
                : null;

            return ['order' => $order, 'pointsAwarded' => $pointsAwarded];
        }, 3);
        $order = $result['order'];

        if ($order->payment_method === 'Midtrans') {
            try {
                $order->load('user');
                $paymentUrl = $midtrans->createPaymentUrl($order, $order->payment_channel);
                $order->update(['payment_url' => $paymentUrl]);
                $request->session()->forget('checkout_preview');

                return redirect()->away($paymentUrl);
            } catch (RequestException|ConnectionException|UnexpectedValueException $exception) {
                $order->update(['status' => 'failed']);
                UserVoucher::where('order_id', $order->id)->update(['order_id' => null]);
                Log::error('Midtrans checkout creation failed.', [
                    'order_number' => $order->order_number,
                    'error' => $exception->getMessage(),
                ]);

                throw ValidationException::withMessages([
                    'payment_method' => 'Pembayaran gagal dibuat. Silakan coba lagi atau hubungi admin.',
                ]);
            }
        }

        $request->session()->forget('checkout_preview');

        return redirect()
            ->route('pesanan.show', $order)
            ->with('success', 'Pesanan berhasil dibayar menggunakan saldo.')
            ->with('order_points_earned', $result['pointsAwarded']);
    }

    public function show(Request $request, Order $order, OrderPointsService $pointsService): View|RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if ($request->boolean('payment_return')) {
            if ($order->status === 'success' && $order->points_awarded_at) {
                return redirect()
                    ->route('pesanan.show', $order)
                    ->with('order_points_earned', $pointsService->pointsForPrice((int) ($order->subtotal ?? $order->price)));
            }
        }

        $order->load('voucher');

        return view('pesanan-detail', compact('order'));
    }
}
