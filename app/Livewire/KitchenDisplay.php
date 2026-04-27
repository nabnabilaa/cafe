<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class KitchenDisplay extends Component
{
    public function startProcessing($orderId)
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->update([
                'kitchen_status' => 'processing',
                'status' => 'processing',
            ]);
        }
    }

    public function markDone($orderId)
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->update([
                'kitchen_status' => 'done',
                'status' => 'ready',
            ]);
        }
    }

    public function render()
    {
        $queued = Order::with(['items', 'table'])
            ->whereIn('kitchen_status', ['queued', 'processing'])
            ->whereIn('status', ['paid', 'processing'])
            ->orderBy('created_at', 'asc')
            ->get();

        $done = Order::with(['items', 'table'])
            ->where('kitchen_status', 'done')
            ->whereDate('created_at', today())
            ->orderByDesc('updated_at')
            ->limit(24)
            ->get();

        return view('livewire.kitchen-display', compact('queued', 'done'));
    }
}
