<div wire:poll.5s class="space-y-2.5">
    @forelse($orders as $order)
    @php
        $ageMin = now()->diffInMinutes($order->created_at);
        $urgent = $ageMin >= 15 && $order->status !== 'ready';
    @endphp
    <div class="border rounded-xl p-3 transition-all {{ $urgent ? 'border-red-200 bg-red-50' : 'border-stone-100 bg-stone-50' }}">
        <div class="flex items-start justify-between gap-2 mb-2">
            <div>
                <div class="font-bold text-sm text-stone-800">Meja {{ $order->table->number }}</div>
                <div class="text-xs text-stone-400">{{ $order->order_number }}</div>
            </div>
            <div class="text-right flex-shrink-0">
                <span class="inline-block text-xs px-2 py-0.5 rounded-full font-semibold
                    {{ $order->status === 'ready' ? 'bg-green-100 text-green-700' :
                      ($order->status === 'processing' ? 'bg-blue-100 text-blue-700' :
                       'bg-amber-100 text-amber-700') }}">
                    {{ $order->statusLabel() }}
                </span>
                @if($urgent)
                <div class="text-xs text-red-500 font-semibold mt-0.5">⚠ {{ $ageMin }}m</div>
                @else
                <div class="text-xs text-stone-400 mt-0.5">{{ $order->created_at->diffForHumans() }}</div>
                @endif
            </div>
        </div>

        <div class="text-xs text-stone-500 mb-2">
            {{ $order->items->count() }} item • {{ $order->formattedTotal() }}
        </div>

        @if($order->status === 'ready')
        <button wire:click="updateStatus({{ $order->id }}, 'delivered')"
                class="w-full bg-green-600 text-white text-xs py-1.5 rounded-lg font-semibold hover:bg-green-700 transition">
            ✓ Tandai Sudah Diantar
        </button>
        @elseif($order->status === 'paid')
        <button wire:click="updateStatus({{ $order->id }}, 'processing')"
                class="w-full bg-blue-600 text-white text-xs py-1.5 rounded-lg font-semibold hover:bg-blue-700 transition">
            🍳 Proses
        </button>
        @endif
    </div>
    @empty
    <div class="text-center py-8 text-stone-400">
        <div class="text-3xl mb-2">✨</div>
        <p class="text-sm">Tidak ada order aktif</p>
    </div>
    @endforelse
</div>
