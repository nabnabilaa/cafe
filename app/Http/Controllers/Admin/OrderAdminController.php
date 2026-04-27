<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['table', 'items', 'payment'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where('order_number', 'like', "%{$request->search}%"))
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.menuItem', 'table', 'payment', 'session', 'voucher']);
        return view('admin.orders.show', compact('order'));
    }

    public function receipt(Order $order)
    {
        $order->load(['items.menuItem', 'table', 'payment', 'voucher']);
        return view('admin.orders.receipt', compact('order'));
    }

    public function updateStatus(Order $order, Request $request)
    {
        $request->validate(['status' => 'required|in:processing,ready,delivered,cancelled']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function kitchenStatus(Order $order, Request $request)
    {
        $request->validate(['kitchen_status' => 'required|in:queued,processing,done']);
        $order->update(['kitchen_status' => $request->kitchen_status]);
        return back()->with('success', 'Status dapur diperbarui.');
    }

    public function kitchen()
    {
        return view('kitchen.display');
    }
}
