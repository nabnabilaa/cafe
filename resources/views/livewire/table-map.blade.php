<div wire:poll.8s class="space-y-6">
    @foreach($tables as $location => $locationTables)
    <div>
        <div class="text-xs font-semibold text-stone-400 uppercase tracking-wider mb-3">{{ $location ?? 'Umum' }}</div>
        <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-2.5">
            @foreach($locationTables as $table)
            @php
                $statusColors = [
                    'available' => 'bg-green-50 border-green-200 text-green-700 hover:border-green-400',
                    'occupied'  => 'bg-red-50 border-red-200 text-red-700 hover:border-red-400',
                    'reserved'  => 'bg-yellow-50 border-yellow-200 text-yellow-700 hover:border-yellow-400',
                    'dirty'     => 'bg-stone-50 border-stone-200 text-stone-400 hover:border-stone-400',
                ];
                $iconMap = ['available'=>'✓', 'occupied'=>'●', 'reserved'=>'◷', 'dirty'=>'✗'];
            @endphp

            <button wire:click="selectTable({{ $table->id }})"
                    class="relative border-2 rounded-xl p-3 text-center transition-all cursor-pointer
                           {{ $statusColors[$table->status] ?? 'bg-stone-50 border-stone-200' }}
                           {{ $selectedTableId === $table->id ? 'ring-2 ring-amber-500 ring-offset-1' : '' }}">
                <div class="text-base mb-1">{{ $iconMap[$table->status] ?? '?' }}</div>
                <div class="font-bold text-sm leading-none">{{ $table->number }}</div>
                <div class="text-xs mt-1 opacity-70">{{ $table->capacity }} kursi</div>
            </button>
            @endforeach
        </div>
    </div>
    @endforeach

    @if($selected)
    <div class="border-t border-stone-100 pt-4 mt-4">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold text-stone-800">
                Detail Meja {{ $selected->number }}
                <span class="ml-2 text-xs font-normal text-stone-400">{{ $selected->location }}</span>
            </h3>
            <button wire:click="selectTable({{ $selected->id }})" class="text-stone-400 hover:text-stone-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="flex gap-2">
            @if($selected->status !== 'available')
            <button wire:click="closeSession({{ $selected->id }})"
                    wire:confirm="Tutup sesi dan kosongkan meja {{ $selected->number }}?"
                    class="flex-1 bg-green-600 text-white text-xs font-semibold py-2 rounded-lg hover:bg-green-700 transition">
                ✓ Kosongkan Meja
            </button>
            @endif
            @if($selected->status !== 'dirty')
            <button wire:click="updateTableStatus({{ $selected->id }}, 'dirty')"
                    class="flex-1 bg-stone-500 text-white text-xs font-semibold py-2 rounded-lg hover:bg-stone-600 transition">
                🧹 Tandai Kotor
            </button>
            @else
            <button wire:click="updateTableStatus({{ $selected->id }}, 'available')"
                    class="flex-1 bg-green-600 text-white text-xs font-semibold py-2 rounded-lg hover:bg-green-700 transition">
                ✓ Sudah Bersih
            </button>
            @endif
        </div>
    </div>
    @endif
</div>
