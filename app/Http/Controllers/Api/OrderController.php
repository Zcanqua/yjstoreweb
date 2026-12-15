<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Order::query()->with('user')->latest();
        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        $orders = $query->paginate((int) $request->integer('per_page', 12));

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar pesanan berhasil diambil.',
            'data' => $orders,
        ]);
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        abort_unless(
            $request->user()->role === 'admin' || $order->user_id === $request->user()->id,
            403,
            'Anda tidak memiliki akses ke pesanan ini.'
        );

        $order->load('user');

        return response()->json([
            'status' => 'success',
            'message' => 'Detail pesanan berhasil diambil.',
            'data' => $order,
        ]);
    }
}
