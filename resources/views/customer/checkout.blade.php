@extends('layouts.app')
@section('title', 'Checkout — Kopi Nusantara')
@section('content')

<div class="max-w-md mx-auto px-4 py-5">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('cart.index') }}" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-100">
            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="font-display text-xl font-bold text-slate-800">Konfirmasi Pesanan</h1>
    </div>

    {{-- Ringkasan item --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 mb-4">
        <h3 class="font-semibold text-slate-700 text-sm mb-3">🛒 Item yang dipesan</h3>
        <div class="space-y-3">
            @foreach($cart as $item)
            <div class="flex items-center gap-3">
                <img src="{{ $item['image'] }}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0 bg-slate-100">
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-slate-800 truncate">{{ $item['name'] }}</div>
                    @if(!empty($item['customization']))
                    <div class="text-xs text-slate-400">
                        {{ collect($item['customization'])->map(fn($v,$k) => "$k: $v")->implode(', ') }}
                    </div>
                    @endif
                </div>
                <div class="text-right flex-shrink-0">
                    <div class="text-xs text-slate-400">x{{ $item['qty'] }}</div>
                    <div class="text-sm font-semibold text-slate-700">
                        Rp {{ number_format($item['unit_price'] * $item['qty'], 0, ',', '.') }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="border-t border-slate-100 mt-4 pt-3 space-y-1.5">
            <div class="flex justify-between text-sm text-slate-500">
                <span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            @if($discount > 0)
            <div class="flex justify-between text-sm text-green-600">
                <span>Diskon</span><span>−Rp {{ number_format($discount, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="flex justify-between font-bold text-slate-800 text-base pt-1">
                <span>Total</span>
                <span class="text-orange-800">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Pilih metode bayar --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 mb-6" x-data="{method:'qris'}">
        <h3 class="font-semibold text-slate-700 text-sm mb-3">💳 Metode Pembayaran</h3>
        <div class="grid grid-cols-2 gap-2.5">
            @foreach([
                ['value'=>'qris','label'=>'QRIS','icon'=>'📱','sub'=>'Semua e-wallet'],
                ['value'=>'gopay','label'=>'GoPay','icon'=>'💚','sub'=>'Via Gojek'],
                ['value'=>'ovo','label'=>'OVO','icon'=>'💜','sub'=>'Via OVO'],
                ['value'=>'transfer','label'=>'Transfer','icon'=>'🏦','sub'=>'Bank apa saja'],
            ] as $m)
            <button @click="method='{{ $m['value'] }}'"
                    :class="method==='{{ $m['value'] }}' ? 'border-orange-600 bg-orange-50' : 'border-slate-200 bg-white'"
                    class="flex items-center gap-2.5 p-3 rounded-xl border-2 transition-all text-left">
                <span class="text-xl">{{ $m['icon'] }}</span>
                <div>
                    <div class="text-sm font-semibold text-slate-800">{{ $m['label'] }}</div>
                    <div class="text-xs text-slate-400">{{ $m['sub'] }}</div>
                </div>
            </button>
            @endforeach
        </div>

        <form action="{{ route('order.place') }}" method="POST" class="mt-4">
            @csrf
            <input type="hidden" name="payment_method" :value="method">
            <button type="submit"
                    class="w-full bg-orange-800 text-white py-4 rounded-2xl font-bold text-base hover:bg-orange-700 active:scale-95 transition-all shadow-lg shadow-orange-800/30">
                Bayar Rp {{ number_format($total, 0, ',', '.') }} →
            </button>
        </form>
    </div>
</div>
@endsection
