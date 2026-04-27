<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;

class OrderMonitor extends Component
{
    public function updateStatus($orderId, $status)
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->update(['status' => $status]);
            if ($status === 'processing') {
                $order->update(['kitchen_status' => 'processing']);
            } elseif ($status === 'delivered') {
                $order->update(['kitchen_status' => 'done']);
            }
        }
    }

    public function render()
    {
        $orders = Order::with(['table', 'items', 'payment'])
            ->whereIn('status', ['paid', 'processing', 'ready'])
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        return view('livewire.order-monitor', compact('orders'));
    }
}
