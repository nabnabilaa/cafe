@extends('layouts.admin')

@section('title', 'Riwayat Pesanan')

@section('admin-content')
<div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-stone-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <h2 class="text-lg font-bold text-stone-800">Daftar Semua Pesanan</h2>
        
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex items-center gap-3 w-full sm:w-auto">
            <select name="status" class="border border-stone-200 rounded-lg px-3 py-2 text-sm text-stone-700 bg-stone-50 focus:outline-none focus:border-amber-500" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Ready</option>
                <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <input type="text" name="search" placeholder="Cari ID Pesanan..." value="{{ request('search') }}" 
                   class="border border-stone-200 rounded-lg px-3 py-2 text-sm text-stone-700 focus:outline-none focus:border-amber-500 w-full sm:w-48">
            <button type="submit" class="bg-stone-800 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-stone-700 transition">Cari</button>
        </form>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-stone-50 border-b border-stone-200 text-stone-500">
                <tr>
                    <th class="px-6 py-4 font-semibold">Order ID</th>
                    <th class="px-6 py-4 font-semibold">Tanggal</th>
                    <th class="px-6 py-4 font-semibold">Meja</th>
                    <th class="px-6 py-4 font-semibold">Total</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($orders as $order)
                <tr class="hover:bg-stone-50 transition">
                    <td class="px-6 py-4 font-mono font-medium text-stone-900">{{ $order->order_number }}</td>
                    <td class="px-6 py-4 text-stone-500">{{ $order->created_at->format('d M Y, H:i') }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center justify-center bg-stone-100 text-stone-700 w-8 h-8 rounded-full font-bold text-xs border border-stone-200">
                            {{ $order->table->number ?? '-' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-bold text-amber-900">{{ $order->formattedTotal() }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold
                            {{ $order->status === 'delivered' ? 'bg-green-100 text-green-700' :
                              ($order->status === 'cancelled' ? 'bg-red-100 text-red-700' :
                              ($order->status === 'pending' ? 'bg-stone-100 text-stone-700' : 'bg-blue-100 text-blue-700')) }}">
                            {{ $order->statusLabel() }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-stone-50 hover:text-amber-700 transition">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-stone-400">Tidak ada pesanan ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
    <div class="p-4 border-t border-stone-200">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
