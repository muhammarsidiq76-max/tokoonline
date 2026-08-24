<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user')->latest();

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10);
        $countMenunggu = Order::where('status', 'menunggu_konfirmasi')->count();

        return view('admin.orders.index', compact('orders', 'countMenunggu'));
    }

    public function confirm($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => 'dibayar']);

        return redirect()->back()->with('success', 'Pembayaran pesanan #' . $order->code . ' berhasil dikonfirmasi.');
    }

    public function reject($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => 'ditolak']);

        return redirect()->back()->with('success', 'Pembayaran pesanan #' . $order->code . ' telah ditolak.');
    }

    public function show($id)
    {
        $order = Order::with(['user', 'details.product'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }
}