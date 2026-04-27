@extends('layouts.app')
@section('title', 'Keranjang — Kopi Nusantara')
@section('content')

<div class="max-w-md mx-auto" x-data="cartPage()">
    <div class="px-4 pt-5 pb-4">
        <div class="flex items-center gap-3 mb-1">
            <a href="{{ route('menu.index') }}" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 hover:bg-slate-200 transition">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="font-display text-xl font-bold text-slate-800">Keranjang Saya</h1>
        </div>
        <p class="text-sm text-slate-400 ml-11">{{ count($cart) }} item</p>
    </div>

    @if(count($cart) === 0)
    <div class="flex flex-col items-center justify-center py-20 px-4">
        <div class="text-6xl mb-4">🛒</div>
        <h2 class="font-display text-lg font-bold text-slate-700 mb-2">Keranjangmu masih kosong</h2>
        <p class="text-slate-400 text-sm text-center mb-6">Yuk tambahkan menu favoritmu!</p>
        <a href="{{ route('menu.index') }}" class="bg-orange-800 text-white px-6 py-2.5 rounded-full font-semibold hover:bg-orange-700 transition">Lihat Menu</a>
    </div>
    @else

    <div class="px-4 space-y-3 mb-4">
        @foreach($cart as $key => $item)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 flex gap-3" x-data="{ qty: {{ $item['qty'] }} }">
            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-16 h-16 rounded-xl object-cover flex-shrink-0 bg-slate-100">
            <div class="flex-1 min-w-0">
                <h3 class="font-semibold text-slate-800 text-sm leading-snug mb-0.5">{{ $item['name'] }}</h3>
                @if(!empty($item['customization']))
                <div class="flex flex-wrap gap-1 mb-1.5">
                    @foreach($item['customization'] as $k => $v)
                    <span class="text-xs bg-orange-50 text-orange-700 border border-orange-200 px-2 py-0.5 rounded-full">{{ $k }}: {{ $v }}</span>
                    @endforeach
                </div>
                @endif
                <div class="flex items-center justify-between mt-1.5">
                    <span class="font-bold text-orange-800 text-sm">Rp {{ number_format($item['unit_price'] * $item['qty'], 0, ',', '.') }}</span>
                    <div class="flex items-center gap-2 bg-slate-50 rounded-full border border-slate-200 px-1 py-0.5">
                        <button @click="updateQty('{{ $key }}', qty - 1)" class="w-6 h-6 rounded-full flex items-center justify-center text-slate-500 hover:bg-slate-100 transition font-bold text-sm">
                            <span x-text="qty <= 1 ? '🗑' : '−'"></span>
                        </button>
                        <span class="w-5 text-center text-sm font-semibold text-slate-700" x-text="qty"></span>
                        <button @click="updateQty('{{ $key }}', qty + 1)" class="w-6 h-6 rounded-full flex items-center justify-center text-slate-500 hover:bg-slate-100 transition font-bold text-sm">+</button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Voucher --}}
    <div class="px-4 mb-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
            <h3 class="font-semibold text-slate-700 text-sm mb-3 flex items-center gap-2">🎟️ Kode Voucher</h3>
            @if($voucher)
            <div class="flex items-center justify-between bg-green-50 border border-green-200 rounded-xl px-3 py-2">
                <div>
                    <div class="text-sm font-semibold text-green-700">{{ $voucher['code'] }}</div>
                    <div class="text-xs text-green-600">{{ $voucher['name'] }}</div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-green-700 font-bold text-sm">−Rp {{ number_format($voucher['discount'], 0, ',', '.') }}</span>
                    <form action="{{ route('cart.voucher.remove') }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="text-slate-400 hover:text-red-500 transition">✕</button>
                    </form>
                </div>
            </div>
            @else
            <form action="{{ route('cart.voucher') }}" method="POST" class="flex gap-2">
                @csrf
                <input type="text" name="code" placeholder="Kode promo" class="flex-1 min-w-0 border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-orange-400 uppercase" style="text-transform:uppercase">
                <button class="bg-orange-800 flex-shrink-0 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-orange-700 transition">Pakai</button>
            </form>
            @if($errors->has('voucher'))
            <p class="text-red-500 text-xs mt-1.5">{{ $errors->first('voucher') }}</p>
            @endif
            @endif
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="px-4 mb-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 space-y-2.5">
            <h3 class="font-semibold text-slate-700 text-sm mb-3">📋 Ringkasan Pesanan</h3>
            <div class="flex justify-between text-sm text-slate-600">
                <span>Subtotal</span>
                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            @if($voucher && $discount > 0)
            <div class="flex justify-between text-sm text-green-600">
                <span>Diskon ({{ $voucher['code'] }})</span>
                <span>−Rp {{ number_format($discount, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="border-t border-slate-100 pt-2.5 flex justify-between items-center">
                <span class="font-bold text-slate-800">Total</span>
                <span class="font-bold text-xl text-orange-800">Rp {{ number_format($subtotal - $discount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Tombol Checkout diletakkan di atas bottom nav (bottom-16) --}}
    <div class="fixed bottom-16 left-1/2 -translate-x-1/2 w-full max-w-md px-4 pb-2 pt-6 bg-gradient-to-t from-[color:var(--cream)] to-transparent z-30 pointer-events-none">
        <a href="{{ route('order.checkout') }}" class="block bg-orange-800 text-white text-center py-4 rounded-2xl font-bold text-base hover:bg-orange-700 active:scale-95 transition-all shadow-lg shadow-orange-800/30 pointer-events-auto">
            Lanjut ke Pembayaran →
        </a>
    </div>
    @endif
</div>

<script>
function cartPage() {
    return {
        async updateQty(key, newQty) {
            if (newQty < 0) return;
            const r = await fetch('/cart/update', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ key, qty: newQty }),
            });
            if ((await r.json()).success) location.reload();
        }
    }
}
</script>
@endsection
