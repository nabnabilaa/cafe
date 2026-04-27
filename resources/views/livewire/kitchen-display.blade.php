<div wire:poll.5s>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-4">
        @forelse($queued as $order)
        @php
            $ageMinutes = now()->diffInMinutes($order->created_at);
            $isUrgent   = $ageMinutes >= 15;
            $isNew      = $ageMinutes < 2;
        @endphp

        <div class="{{ $isUrgent ? 'border-red-500' : ($order->kitchen_status === 'processing' ? 'border-blue-500' : 'border-yellow-500') }}
                    rounded-2xl border-2 overflow-hidden bg-gray-800">

            <div class="px-4 py-3 flex items-center justify-between
                        {{ $order->kitchen_status === 'processing' ? 'bg-blue-600' : ($isUrgent ? 'bg-red-600' : 'bg-yellow-500') }}">
                <div class="flex items-center gap-2">
                    <span class="text-white font-black text-xl">Meja {{ $order->table->number }}</span>
                    @if($isUrgent)
                    <span class="bg-white/20 text-white text-xs px-2 py-0.5 rounded-full font-semibold animate-pulse">⚠ {{ $ageMinutes }}m</span>
                    @endif
                </div>
                <div class="text-right">
                    <div class="text-white/80 text-xs">{{ $order->order_number }}</div>
                    <div class="text-white font-bold text-sm">{{ $order->created_at->format('H:i') }}</div>
                </div>
            </div>

            <div class="p-4 space-y-3">
                @foreach($order->items as $item)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-white font-black text-sm flex-shrink-0">{{ $item->qty }}x</div>
                    <div class="flex-1">
                        <div class="text-white font-semibold text-sm leading-snug">{{ $item->item_name }}</div>
                        @if($item->customization)
                        <div class="mt-1 space-y-0.5">
                            @foreach($item->customization as $k => $v)
                            @if($k !== 'Catatan')
                            <span class="inline-block text-xs bg-white/10 text-gray-300 px-2 py-0.5 rounded-md mr-1">{{ $v }}</span>
                            @endif
                            @endforeach
                            @if(isset($item->customization['Catatan']))
                            <div class="text-yellow-300 text-xs mt-1">📝 {{ $item->customization['Catatan'] }}</div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach

                @if($order->notes)
                <div class="bg-yellow-500/10 border border-yellow-500/30 rounded-xl px-3 py-2 text-yellow-300 text-xs">📝 {{ $order->notes }}</div>
                @endif
            </div>

            <div class="px-4 pb-4">
                <div class="flex items-center justify-between text-xs text-gray-400 mb-3">
                    <span>Masuk {{ $order->created_at->diffForHumans() }}</span>
                    <span class="{{ $isUrgent ? 'text-red-400 font-bold' : '' }}">{{ $ageMinutes }}m berlalu</span>
                </div>

                @if($order->kitchen_status === 'queued')
                <button wire:click="startProcessing({{ $order->id }})" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 rounded-xl text-sm transition active:scale-95">🍳 Mulai Proses</button>
                @else
                <button wire:click="markDone({{ $order->id }})" class="w-full bg-green-600 hover:bg-green-500 text-white font-bold py-2.5 rounded-xl text-sm transition active:scale-95">✅ Selesai — Siap Antar</button>
                @endif
            </div>
        </div>

        @empty
        <div class="col-span-full flex flex-col items-center justify-center py-24 text-center">
            <div class="text-6xl mb-4">✨</div>
            <div class="text-white text-xl font-bold mb-2">Semua bersih!</div>
            <div class="text-gray-400 text-sm">Tidak ada pesanan yang perlu diproses saat ini.</div>
        </div>
        @endforelse
    </div>

    @if($done->count() > 0)
    <div class="mt-8">
        <div class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-3 flex items-center gap-2">
            <div class="flex-1 h-px bg-gray-700"></div>
            ✅ Selesai hari ini ({{ $done->count() }})
            <div class="flex-1 h-px bg-gray-700"></div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3">
            @foreach($done as $order)
            <div class="bg-gray-800/50 border border-gray-700 rounded-xl p-3 opacity-60">
                <div class="text-green-400 text-xs font-bold mb-1">✅ Meja {{ $order->table->number }}</div>
                <div class="text-gray-400 text-xs">{{ $order->order_number }}</div>
                <div class="text-gray-500 text-xs mt-1">{{ $order->items->count() }} item</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
