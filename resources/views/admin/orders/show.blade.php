@extends('layouts.admin')

@section('title', 'Detail Pesanan #' . $order->order_number)

@section('admin-content')
<div class="mb-4 flex items-center justify-between">
    <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-stone-500 hover:text-stone-800 transition flex items-center gap-1">
        ← Kembali ke Daftar Pesanan
    </a>
    
    <a href="{{ route('admin.orders.receipt', $order) }}" target="_blank" class="text-sm font-bold text-amber-800 bg-amber-50 border border-amber-200 px-4 py-2 rounded-lg hover:bg-amber-100 transition flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
        Cetak Struk
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        {{-- Detail Item --}}
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-stone-200 flex items-center justify-between">
                <h2 class="font-bold text-lg text-stone-800">Daftar Item</h2>
                <span class="text-sm font-semibold text-stone-500">{{ $order->items->count() }} item</span>
            </div>
            <div class="divide-y divide-stone-100">
                @foreach($order->items as $item)
                <div class="p-5 flex gap-4">
                    <img src="{{ $item->menuItem->imageUrl() }}" alt="{{ $item->menu_name }}" class="w-16 h-16 rounded-xl object-cover border border-stone-100">
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="font-bold text-stone-800">{{ $item->menu_name }}</h3>
                            <div class="font-bold text-amber-900">Rp {{ number_format($item->unit_price * $item->qty, 0, ',', '.') }}</div>
                        </div>
                        <div class="text-sm text-stone-500 mb-1.5">{{ $item->qty }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</div>
                        
                        @if($item->customization)
                        <div class="flex flex-wrap gap-1">
                            @foreach($item->customization as $k => $v)
                            <span class="text-xs bg-stone-50 border border-stone-200 px-2 py-0.5 rounded-md text-stone-600">{{ $k }}: {{ $v }}</span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="space-y-6">
        {{-- Ringkasan Pesanan --}}
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-5">
            <h2 class="font-bold text-lg text-stone-800 mb-4">Ringkasan</h2>
            
            <div class="space-y-3 text-sm">
                <div class="flex justify-between text-stone-600">
                    <span>Meja</span>
                    <span class="font-bold text-stone-900">{{ $order->table->number ?? '-' }} ({{ $order->table->location ?? '-' }})</span>
                </div>
                <div class="flex justify-between text-stone-600">
                    <span>Waktu Dipesan</span>
                    <span class="font-semibold">{{ $order->created_at->format('d M, H:i') }}</span>
                </div>
                <div class="flex justify-between text-stone-600">
                    <span>Waktu Tunggu</span>
                    @php
                        $waitingMin = $order->created_at->diffInMinutes(now());
                        $isWaiting = !in_array($order->status, ['delivered', 'cancelled']);
                    @endphp
                    <span class="font-bold {{ $isWaiting && $waitingMin > 15 ? 'text-red-600' : 'text-stone-900' }}">
                        {{ $isWaiting ? $waitingMin . ' menit' : '-' }}
                    </span>
                </div>
                <div class="pt-3 border-t border-stone-100 flex justify-between text-stone-600">
                    <span>Subtotal</span>
                    <span class="font-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($order->discount_amount > 0)
                <div class="flex justify-between text-green-600">
                    <span>Diskon ({{ $order->voucher->code ?? 'Voucher' }})</span>
                    <span class="font-semibold">−Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="pt-3 border-t border-stone-100 flex justify-between items-center">
                    <span class="font-bold text-stone-800">Total</span>
                    <span class="font-bold text-xl text-amber-800">{{ $order->formattedTotal() }}</span>
                </div>
            </div>
        </div>

        {{-- Aksi Status --}}
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-5">
            <h2 class="font-bold text-lg text-stone-800 mb-4">Perbarui Status</h2>
            
            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="space-y-3">
                @csrf @method('PATCH')
                <div>
                    <label class="block text-xs font-semibold text-stone-500 mb-1">Status Pelayanan (Frontend)</label>
                    <select name="status" class="w-full border border-stone-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-amber-500">
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="ready" {{ $order->status === 'ready' ? 'selected' : '' }}>Ready</option>
                        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-stone-800 text-white font-semibold py-2 rounded-lg text-sm hover:bg-stone-700 transition">Update Status</button>
            </form>

            <hr class="my-4 border-stone-100">

            <form action="{{ route('admin.orders.kitchen', $order) }}" method="POST" class="space-y-3">
                @csrf @method('PATCH')
                <div>
                    <label class="block text-xs font-semibold text-stone-500 mb-1">Status Dapur (KDS)</label>
                    <select name="kitchen_status" class="w-full border border-stone-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-amber-500">
                        <option value="queued" {{ $order->kitchen_status === 'queued' ? 'selected' : '' }}>Queued</option>
                        <option value="processing" {{ $order->kitchen_status === 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="done" {{ $order->kitchen_status === 'done' ? 'selected' : '' }}>Done</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-stone-800 text-white font-semibold py-2 rounded-lg text-sm hover:bg-stone-700 transition">Update Dapur</button>
            </form>
        </div>
    </div>
</div>
@endsection
