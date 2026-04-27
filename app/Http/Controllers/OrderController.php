<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\TableSession;
use App\Models\Voucher;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart     = session('cart', []);
        $voucher  = session('cart_voucher');

        if (empty($cart)) return redirect()->route('cart.index');

        $subtotal = collect($cart)->sum(fn($i) => $i['unit_price'] * $i['qty']);
        $discount = $voucher['discount'] ?? 0;
        $total    = max(0, $subtotal - $discount);

        return view('customer.checkout', compact('cart', 'subtotal', 'discount', 'total', 'voucher'));
    }

    public function place(Request $request)
    {
        $request->validate(['payment_method' => 'required|string']);

        $cart     = session('cart', []);
        $voucher  = session('cart_voucher');

        if (empty($cart)) return redirect()->route('cart.index');

        // Ambil atau buat table session
        $tableSessionId = null;
        $tableId        = null;

        if ($token = $request->cookie('table_session_token')) {
            $session        = TableSession::where('token', $token)->whereNull('closed_at')->first();
            $tableSessionId = $session?->id;
            $tableId        = $session?->table_id;
        }

        if (! $tableId) {
            // Fallback: gunakan meja pertama untuk demo
            $defaultTable = \App\Models\Table::first();
            $tableId = $defaultTable?->id ?? 1;
        }

        $subtotal   = collect($cart)->sum(fn($i) => $i['unit_price'] * $i['qty']);
        $discount   = 0;
        $voucherId  = null;

        if ($voucher) {
            $voucherModel = Voucher::where('code', $voucher['code'])->first();
            if ($voucherModel && $voucherModel->isValid($subtotal)) {
                $discount  = $voucherModel->calculateDiscount($subtotal);
                $voucherId = $voucherModel->id;
                $voucherModel->increment('used_count');
            }
        }

        $total = max(0, $subtotal - $discount);

        // Buat order
        $order = Order::create([
            'table_session_id' => $tableSessionId,
            'table_id'         => $tableId,
            'subtotal'         => $subtotal,
            'discount'         => $discount,
            'total'            => $total,
            'voucher_id'       => $voucherId,
            'notes'            => $request->notes,
        ]);

        // Buat order items
        foreach ($cart as $item) {
            $order->items()->create([
                'menu_item_id'  => $item['item_id'],
                'item_name'     => $item['name'],
                'unit_price'    => $item['unit_price'],
                'qty'           => $item['qty'],
                'subtotal'      => $item['unit_price'] * $item['qty'],
                'customization' => $item['customization'] ?: null,
            ]);
        }

        // Buat record pembayaran (mock for dev)
        $payment = $order->payment()->create([
            'method' => $request->payment_method,
            'amount' => $total,
            'status' => 'pending',
            'snap_token' => 'mock-snap-token-' . \Illuminate\Support\Str::random(10),
        ]);

        // Kosongkan keranjang
        session()->forget(['cart', 'cart_voucher']);

        // Mock: langsung tandai sebagai paid untuk dev
        $payment->markAsPaid(['payment_type' => $request->payment_method]);

        return redirect()->route('order.status', $order);
    }

    public function status(Order $order)
    {
        if (request()->wantsJson()) {
            return response()->json([
                'status'         => $order->status,
                'kitchen_status' => $order->kitchen_status,
                'status_label'   => $order->statusLabel(),
            ]);
        }

        $order->load(['items', 'table', 'payment']);
        return view('customer.order-status', compact('order'));
    }

    public function receipt(Order $order)
    {
        $order->load(['items', 'table', 'payment']);
        return view('customer.receipt', compact('order'));
    }
}
