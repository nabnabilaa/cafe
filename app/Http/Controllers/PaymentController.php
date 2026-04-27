<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function webhook(Request $request)
    {
        $payload = $request->all();
        Log::info('Payment webhook', $payload);

        // Mock: cari order dan tandai paid
        if (isset($payload['order_id'])) {
            $orderId = str_replace('ORD-', '', $payload['order_id']);
            $order = Order::find($orderId);

            if ($order && $order->payment) {
                $transactionStatus = $payload['transaction_status'] ?? 'settlement';

                if (in_array($transactionStatus, ['capture', 'settlement'])) {
                    $order->payment->markAsPaid($payload);
                } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                    $order->payment->update(['status' => 'failed']);
                    $order->update(['status' => 'cancelled']);
                }
            }
        }

        return response()->json(['message' => 'OK']);
    }
}
