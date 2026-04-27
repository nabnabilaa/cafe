<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// ─── Halaman utama ───────────────────────────────────
Route::get('/', function () {
    return redirect()->route('menu.index');
});

// ─── QR Scan Entry ───────────────────────────────────
Route::get('/table/{table}', [MenuController::class, 'tableEntry'])->name('table.entry');

// ─── Menu ────────────────────────────────────────────
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/table/{table}', [MenuController::class, 'index'])->name('menu.table');
Route::get('/menu/{item}', [MenuController::class, 'show'])->name('menu.show');

// ─── Cart ────────────────────────────────────────────
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/voucher', [CartController::class, 'applyVoucher'])->name('cart.voucher');
Route::delete('/cart/voucher', [CartController::class, 'removeVoucher'])->name('cart.voucher.remove');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

// ─── Order ───────────────────────────────────────────
Route::get('/checkout', [OrderController::class, 'checkout'])->name('order.checkout');
Route::post('/order/place', [OrderController::class, 'place'])->name('order.place');
Route::get('/order/{order}', [OrderController::class, 'status'])->name('order.status');
Route::get('/order/{order}/status', [OrderController::class, 'status'])->name('order.status.json');
Route::get('/history', function () {
    return view('customer.history');
})->name('orders.history');
Route::post('/api/orders/history', function (\Illuminate\Http\Request $request) {
    $ids = $request->input('ids', []);
    $orders = \App\Models\Order::whereIn('id', $ids)->orderBy('created_at', 'desc')->get();
    return response()->json($orders->map(function($o) {
        return [
            'id' => $o->id,
            'date' => $o->created_at->format('d M Y, H:i'),
            'total' => $o->total,
            'status_label' => $o->statusLabel(),
            'status' => $o->status,
            'url' => route('order.status', $o->id)
        ];
    }));
});

// ─── Favorites ───────────────────────────────────────
Route::get('/favorites', function () {
    $items = \App\Models\MenuItem::available()->get();
    $mappedItems = $items->map(function($i) {
        $j = $i->only(['id','name','description','price','is_featured','prep_time','rating_avg','rating_count','variants','tags']);
        $j['image'] = $i->imageUrl();
        return $j;
    });
    return view('customer.favorites', ['items' => $mappedItems]);
})->name('favorites.index');

// ─── Payment Webhook (CSRF excluded) ────────────────
Route::post('/payment/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');

// ─── Admin Routes ────────────────────────────────────
require __DIR__.'/admin.php';
