<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Voucher;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function getCart(): array
    {
        return session('cart', []);
    }

    private function saveCart(array $cart): void
    {
        session(['cart' => $cart]);
    }

    public function index()
    {
        $cart     = $this->getCart();
        $voucher  = session('cart_voucher');
        $subtotal = collect($cart)->sum(fn($i) => $i['unit_price'] * $i['qty']);
        $discount = 0;

        if ($voucher) {
            $voucherModel = Voucher::where('code', $voucher['code'])->first();
            if ($voucherModel && $voucherModel->isValid($subtotal)) {
                $discount = $voucherModel->calculateDiscount($subtotal);
            } else {
                session()->forget('cart_voucher');
                $voucher = null;
            }
        }

        return view('customer.cart', compact('cart', 'voucher', 'subtotal', 'discount'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'item_id'       => 'required|exists:menu_items,id',
            'qty'           => 'required|integer|min:1|max:20',
            'customization' => 'nullable|array',
        ]);

        $item = MenuItem::available()->findOrFail($request->item_id);
        $cart = $this->getCart();

        $key = $item->id . '_' . md5(json_encode($request->customization ?? []));

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $request->qty;
        } else {
            $cart[$key] = [
                'item_id'       => $item->id,
                'name'          => $item->name,
                'unit_price'    => $item->price,
                'image'         => $item->imageUrl(),
                'qty'           => $request->qty,
                'customization' => $request->customization ?? [],
                'key'           => $key,
            ];
        }

        $this->saveCart($cart);

        if ($request->wantsJson()) {
            return response()->json([
                'success'   => true,
                'cart_count'=> array_sum(array_column($cart, 'qty')),
                'message'   => $item->name . ' ditambahkan ke keranjang',
            ]);
        }

        return back()->with('success', $item->name . ' ditambahkan ke keranjang!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
            'qty' => 'required|integer|min:0|max:20',
        ]);

        $cart = $this->getCart();

        if (isset($cart[$request->key])) {
            if ($request->qty === 0) {
                unset($cart[$request->key]);
            } else {
                $cart[$request->key]['qty'] = $request->qty;
            }
        }

        $this->saveCart($cart);

        return response()->json([
            'success'   => true,
            'cart_count'=> array_sum(array_column($cart, 'qty')),
        ]);
    }

    public function remove(Request $request)
    {
        $cart = $this->getCart();
        unset($cart[$request->key]);
        $this->saveCart($cart);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function applyVoucher(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $cart     = $this->getCart();
        $subtotal = collect($cart)->sum(fn($i) => $i['unit_price'] * $i['qty']);

        $voucher = Voucher::where('code', strtoupper($request->code))->first();

        if (! $voucher) {
            return back()->withErrors(['voucher' => 'Kode voucher tidak ditemukan.']);
        }

        if (! $voucher->isValid($subtotal)) {
            return back()->withErrors(['voucher' => 'Voucher tidak dapat digunakan (expired, habis, atau minimal order tidak terpenuhi).']);
        }

        session(['cart_voucher' => [
            'code'     => $voucher->code,
            'name'     => $voucher->name,
            'discount' => $voucher->calculateDiscount($subtotal),
        ]]);

        return back()->with('success', 'Voucher ' . $voucher->code . ' berhasil diterapkan!');
    }

    public function removeVoucher()
    {
        session()->forget('cart_voucher');
        return back()->with('success', 'Voucher dihapus.');
    }

    public function count()
    {
        $cart = $this->getCart();
        return response()->json(['count' => array_sum(array_column($cart, 'qty'))]);
    }
}
