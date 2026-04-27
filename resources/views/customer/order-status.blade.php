@extends('layouts.app')
@section('title', 'Status Pesanan #{{ $order->order_number }}')
@section('content')

<div class="max-w-md mx-auto px-4 py-6" x-data="orderTracking()" x-init="startPolling()">

    <div class="text-center mb-8">
        <div class="text-5xl mb-3" x-text="statusEmoji"></div>
        <h1 class="font-display text-2xl font-bold text-slate-800 mb-1" x-text="statusTitle"></h1>
        <p class="text-slate-400 text-sm" x-text="statusDesc"></p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 mb-4">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-xs text-slate-400 mb-0.5">Nomor Pesanan</div>
                <div class="font-bold text-slate-800 text-lg">{{ $order->order_number }}</div>
            </div>
            <div class="text-right">
                <div class="text-xs text-slate-400 mb-0.5">Meja</div>
                <div class="font-bold text-slate-800">{{ $order->table->number }}</div>
            </div>
        </div>
    </div>

    {{-- Progress tracker --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-4">
        <div class="relative">
            <div class="absolute left-4 top-4 bottom-4 w-0.5 bg-slate-100"></div>
            <div class="absolute left-4 top-4 w-0.5 bg-orange-400 transition-all duration-700"
                 :style="'height: ' + progressHeight + '%'"></div>

            <div class="space-y-6">
                @php
                $steps = [
                    ['key'=>'paid','label'=>'Pembayaran Diterima','sub'=>'Pesananmu masuk ke sistem'],
                    ['key'=>'processing','label'=>'Sedang Diproses','sub'=>'Dapur sedang membuatkan pesananmu'],
                    ['key'=>'ready','label'=>'Siap Diantar','sub'=>'Pesananmu sudah siap!'],
                    ['key'=>'delivered','label'=>'Sudah Diantar','sub'=>'Selamat menikmati! 😊'],
                ];
                $statusOrder = ['pending'=>-1,'paid'=>0,'processing'=>1,'ready'=>2,'delivered'=>3,'cancelled'=>-1];
                $currentIdx  = $statusOrder[$order->status] ?? -1;
                @endphp

                @foreach($steps as $i => $step)
                @php $done = $currentIdx >= $i; $active = $currentIdx === $i; @endphp
                <div class="flex items-start gap-4 relative">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center z-10 flex-shrink-0 transition-all duration-500
                        {{ $done ? 'bg-orange-500 text-white shadow-md shadow-orange-200' : 'bg-slate-100 text-slate-300' }}">
                        @if($done && !$active)
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        @elseif($active)
                            <div class="w-3 h-3 bg-white rounded-full animate-pulse"></div>
                        @else
                            <div class="w-2.5 h-2.5 bg-slate-300 rounded-full"></div>
                        @endif
                    </div>
                    <div class="pt-1">
                        <div class="font-semibold text-sm {{ $done ? 'text-slate-800' : 'text-slate-400' }}">
                            {{ $step['label'] }}
                            @if($active) <span class="text-orange-500 text-xs font-normal ml-1">● Sekarang</span> @endif
                        </div>
                        <div class="text-xs text-slate-400 mt-0.5">{{ $step['sub'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Detail pesanan --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 mb-4">
        <h3 class="font-semibold text-slate-700 text-sm mb-3">Detail Pesanan</h3>
        <div class="space-y-2.5">
            @foreach($order->items as $item)
            <div class="flex items-center justify-between gap-3">
                <div class="flex-1">
                    <span class="text-sm text-slate-700">{{ $item->item_name }}</span>
                    <span class="text-slate-400 text-xs ml-1">x{{ $item->qty }}</span>
                </div>
                <span class="text-sm font-semibold text-slate-700">
                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                </span>
            </div>
            @endforeach
        </div>
        <div class="border-t border-slate-100 mt-3 pt-3 flex justify-between">
            <span class="font-bold text-slate-800">Total</span>
            <span class="font-bold text-orange-800">{{ $order->formattedTotal() }}</span>
        </div>
    </div>

    @if($order->status === 'delivered')
    <a href="{{ route('menu.index') }}"
       class="block bg-orange-800 text-white text-center py-4 rounded-2xl font-bold hover:bg-orange-700 transition mb-3">
        Pesan Lagi 🎉
    </a>
    @endif

    <p class="text-center text-xs text-slate-400">
        Halaman ini otomatis diperbarui
    </p>
</div>

<script>
function orderTracking() {
    const statusMap = {
        pending:    { emoji:'⏳', title:'Menunggu Pembayaran', desc:'Selesaikan pembayaranmu ya...', progress: 0 },
        paid:       { emoji:'✅', title:'Pembayaran Diterima!', desc:'Pesananmu sudah masuk ke dapur.', progress: 25 },
        processing: { emoji:'👨‍🍳', title:'Sedang Diproses', desc:'Tim dapur kami sedang menyiapkan pesananmu.', progress: 55 },
        ready:      { emoji:'🔔', title:'Pesanan Siap!', desc:'Pesananmu siap diantar ke mejamu.', progress: 80 },
        delivered:  { emoji:'🎉', title:'Pesanan Diantar!', desc:'Selamat menikmati! Jangan lupa kasih rating ya 😊', progress: 100 },
        cancelled:  { emoji:'❌', title:'Pesanan Dibatalkan', desc:'Hubungi kasir jika ada pertanyaan.', progress: 0 },
    };

    return {
        currentStatus: '{{ $order->status }}',
        get statusEmoji()  { return statusMap[this.currentStatus]?.emoji ?? '⏳'; },
        get statusTitle()  { return statusMap[this.currentStatus]?.title ?? ''; },
        get statusDesc()   { return statusMap[this.currentStatus]?.desc ?? ''; },
        get progressHeight(){ return statusMap[this.currentStatus]?.progress ?? 0; },

        startPolling() {
            setInterval(async () => {
                try {
                    const r = await fetch('/order/{{ $order->id }}/status', {
                        headers: { 'Accept': 'application/json' }
                    });
                    const d = await r.json();
                    if (d.status !== this.currentStatus) {
                        this.currentStatus = d.status;
                    }
                } catch(e) {}
            }, 5000);
        }
    }
}
</script>
@endsection
