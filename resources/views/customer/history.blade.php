@extends('layouts.app')

@section('title', 'Riwayat Pesanan — Kopi Nusantara')

@section('content')
<div class="max-w-md mx-auto" x-data="historyPage()">
    <div class="px-4 pt-5 pb-4 border-b border-slate-100">
        <h1 class="font-display text-xl font-bold text-slate-800">Riwayat Pesanan</h1>
        <p class="text-sm text-slate-400">Daftar pesanan terakhir Anda di perangkat ini</p>
    </div>

    {{-- Loading State --}}
    <div x-show="loading" class="py-20 flex justify-center">
        <div class="w-8 h-8 border-4 border-orange-200 border-t-orange-600 rounded-full animate-spin"></div>
    </div>

    {{-- Empty State --}}
    <div x-show="!loading && orders.length === 0" class="flex flex-col items-center justify-center py-20 px-4" x-cloak>
        <div class="text-6xl mb-4">🧾</div>
        <h2 class="font-display text-lg font-bold text-slate-700 mb-2">Belum ada pesanan</h2>
        <p class="text-slate-400 text-sm text-center mb-6">Anda belum pernah melakukan pesanan dari perangkat ini.</p>
        <a href="{{ route('menu.index') }}" class="bg-orange-600 text-white px-6 py-2.5 rounded-full font-semibold hover:bg-orange-500 transition">Pesan Sekarang</a>
    </div>

    {{-- Daftar Pesanan --}}
    <div x-show="!loading && orders.length > 0" class="px-4 py-4 space-y-4" x-cloak>
        <template x-for="order in orders" :key="order.id">
            <a :href="order.url" class="block bg-white rounded-2xl shadow-sm border border-slate-100 p-4 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <div class="text-xs text-slate-400 mb-0.5" x-text="order.date"></div>
                        <div class="font-bold text-slate-800">Order #<span x-text="order.id"></span></div>
                    </div>
                    <div class="text-xs font-semibold px-2.5 py-1 rounded-full"
                         :class="{
                             'bg-green-100 text-green-700': order.status === 'completed',
                             'bg-orange-100 text-orange-700': order.status === 'processing',
                             'bg-blue-100 text-blue-700': order.status === 'paid',
                             'bg-slate-100 text-slate-700': order.status === 'pending',
                             'bg-red-100 text-red-700': order.status === 'cancelled'
                         }" x-text="order.status_label">
                    </div>
                </div>
                <div class="flex justify-between items-end pt-3 border-t border-slate-100">
                    <span class="text-sm text-slate-500">Total Belanja</span>
                    <span class="font-bold text-orange-600" x-text="'Rp ' + Number(order.total).toLocaleString('id-ID')"></span>
                </div>
            </a>
        </template>
    </div>
</div>

<script>
    function historyPage() {
        return {
            loading: true,
            orders: [],
            async init() {
                let savedIds = [];
                try {
                    savedIds = JSON.parse(localStorage.getItem('kn_orders') || '[]');
                } catch(e) {}
                
                if (savedIds.length === 0) {
                    this.loading = false;
                    return;
                }

                try {
                    const r = await fetch('/api/orders/history', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ ids: savedIds })
                    });
                    this.orders = await r.json();
                } catch(e) {
                    console.error(e);
                } finally {
                    this.loading = false;
                }
            }
        }
    }
</script>
@endsection
