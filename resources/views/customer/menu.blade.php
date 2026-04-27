@extends('layouts.app')

@section('title', 'Menu — Kopi Nusantara')

@push('styles')
<style>
    /* ── Hero Enhancements ── */
    .hero-menu {
        background: linear-gradient(135deg, #1a0f0a 0%, #2d1810 30%, #4a2c1a 60%, #6b3a1f 100%);
        position: relative;
        overflow: hidden;
    }
    .hero-menu::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 600px 400px at 80% 20%, rgba(234,88,12,0.18) 0%, transparent 70%),
            radial-gradient(ellipse 400px 300px at 10% 80%, rgba(180,83,9,0.12) 0%, transparent 70%);
        pointer-events: none;
    }
    .hero-menu::after {
        content: '☕';
        position: absolute;
        right: -20px;
        bottom: -10px;
        font-size: 160px;
        opacity: 0.06;
        pointer-events: none;
        transform: rotate(-15deg);
    }
    .hero-float {
        animation: heroFloat 6s ease-in-out infinite;
    }
    @keyframes heroFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }

    /* ── Search Glass ── */
    .search-glass {
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.6);
        box-shadow: 0 8px 32px rgba(0,0,0,0.08), 0 2px 8px rgba(0,0,0,0.04);
        transition: box-shadow 0.3s ease, transform 0.2s ease;
    }
    .search-glass:focus-within {
        box-shadow: 0 12px 40px rgba(234,88,12,0.12), 0 4px 12px rgba(0,0,0,0.06);
        transform: translateY(-1px);
    }

    /* ── Popular Carousel ── */
    .popular-card {
        background: white;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        transition: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        overflow: hidden;
    }
    .popular-card:hover, .popular-card:active {
        box-shadow: 0 8px 28px rgba(234,88,12,0.15), 0 4px 12px rgba(0,0,0,0.06);
        transform: translateY(-3px);
    }
    .popular-card .card-img {
        transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .popular-card:hover .card-img {
        transform: scale(1.08);
    }

    /* ── Category Pills ── */
    .cat-pill {
        transition: all 0.25s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        border: 1.5px solid transparent;
        position: relative;
        overflow: hidden;
    }
    .cat-pill::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(234,88,12,0.08), transparent);
        opacity: 0;
        transition: opacity 0.25s ease;
        border-radius: inherit;
    }
    .cat-pill:hover::before { opacity: 1; }
    .cat-pill-active {
        background: linear-gradient(135deg, #1e293b, #334155) !important;
        color: white !important;
        border-color: transparent !important;
        box-shadow: 0 4px 14px rgba(30,41,59,0.25);
    }
    .cat-pill-inactive {
        background: white;
        color: #475569;
        border-color: #e2e8f0;
    }

    /* ── Menu Grid Cards ── */
    .menu-card {
        background: white;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 1px 8px rgba(0,0,0,0.04);
        transition: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        overflow: hidden;
    }
    .menu-card:hover {
        box-shadow: 0 12px 36px rgba(0,0,0,0.1);
        transform: translateY(-4px);
        border-color: rgba(234,88,12,0.15);
    }
    .menu-card .menu-img {
        transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .menu-card:hover .menu-img {
        transform: scale(1.08);
    }
    .menu-add-btn {
        background: linear-gradient(135deg, #1e293b, #334155);
        transition: all 0.25s ease;
        box-shadow: 0 2px 8px rgba(30,41,59,0.3);
    }
    .menu-add-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 14px rgba(30,41,59,0.4);
    }

    /* ── Stagger animation ── */
    .stagger-in {
        opacity: 0;
        transform: translateY(16px);
        animation: staggerFade 0.5s ease forwards;
    }
    @keyframes staggerFade {
        to { opacity: 1; transform: translateY(0); }
    }

    /* ── Section Title Deco ── */
    .section-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, #fff7ed, #fef3c7);
        border: 1px solid rgba(234,88,12,0.1);
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        color: #9a3412;
    }

    /* ── Category section header ── */
    .cat-header-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: linear-gradient(135deg, #fff7ed, #fed7aa);
        font-size: 22px;
        box-shadow: 0 2px 8px rgba(234,88,12,0.1);
    }

    /* ── Badge styles ── */
    .badge-popular {
        background: linear-gradient(135deg, #f97316, #ea580c);
        box-shadow: 0 2px 8px rgba(249,115,22,0.35);
    }
    .badge-rating {
        background: rgba(0,0,0,0.55);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    /* ── Out of stock overlay ── */
    .oos-overlay {
        background: rgba(15,23,42,0.6);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(3px);
    }

    /* ── Sticky category bar ── */
    .cat-bar {
        background: rgba(253,246,238,0.92);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-bottom: 1px solid rgba(0,0,0,0.04);
    }
</style>
@endpush

@section('content')

{{-- ══════════════════════════════════════════════
     HERO SECTION
══════════════════════════════════════════════ --}}
<div class="hero-menu text-white px-5 pt-8 pb-20">
    {{-- Decorative floating elements --}}
    <div class="absolute top-6 right-8 w-20 h-20 rounded-full border border-white/[0.06] hero-float"></div>
    <div class="absolute top-20 right-24 w-8 h-8 rounded-full bg-orange-500/10 hero-float" style="animation-delay: -2s"></div>
    <div class="absolute bottom-12 left-6 w-14 h-14 rounded-full border border-white/[0.04] hero-float" style="animation-delay: -3s"></div>

    <div class="max-w-md mx-auto relative">
        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-3.5 py-1.5 mb-4">
            <span class="w-2 h-2 rounded-full bg-orange-400 animate-pulse"></span>
            <span class="text-orange-200 text-xs font-medium tracking-wide">Selamat datang</span>
        </div>

        <h1 class="font-display text-[32px] font-bold mb-3 leading-[1.15] tracking-tight">
            Pesan dengan<br>
            <span class="bg-gradient-to-r from-orange-300 via-amber-200 to-orange-300 bg-clip-text text-transparent">mudah & nyaman</span>
        </h1>
        <p class="text-white/60 text-sm leading-relaxed max-w-[280px]">Pilih menu favoritmu, kami siapkan dengan penuh cinta dan kehangatan.</p>

        @if(isset($table) && $table)
        <div class="mt-5 inline-flex items-center gap-2.5 bg-white/10 backdrop-blur-md rounded-2xl px-4 py-2.5 border border-white/10">
            <div class="w-8 h-8 rounded-xl bg-green-500/20 flex items-center justify-center">
                <div class="w-2.5 h-2.5 bg-green-400 rounded-full animate-pulse"></div>
            </div>
            <div>
                <div class="text-white/90 text-xs font-semibold">Meja {{ $table->number }}</div>
                <div class="text-white/40 text-[10px]">{{ $table->location }} • {{ $table->capacity }} kursi</div>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- ══════════════════════════════════════════════
     SEARCH BAR
══════════════════════════════════════════════ --}}
<div class="max-w-md mx-auto px-4 -mt-7 mb-6 relative z-10" x-data="{search: ''}">
    <div class="search-glass rounded-2xl px-4 py-3.5 flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-orange-50 flex items-center justify-center flex-shrink-0">
            <svg class="w-4.5 h-4.5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
        <input type="text"
               x-model="search"
               placeholder="Cari menu favoritmu..."
               class="flex-1 text-sm text-slate-700 placeholder-slate-400 outline-none bg-transparent font-medium">
        <button x-show="search" @click="search=''" x-transition class="text-slate-400 hover:text-slate-600 p-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>


{{-- ══════════════════════════════════════════════
     POPULER — Best Sellers
══════════════════════════════════════════════ --}}
@if($popularItems->count() > 0)
<div class="max-w-md mx-auto px-4 mb-8">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2.5">
            <span class="section-badge">🔥 Terpopuler</span>
        </div>
        <span class="text-[11px] text-slate-400 font-medium">Favorit pelanggan</span>
    </div>

    <div class="flex gap-3.5 overflow-x-auto pb-3 -mx-1 px-1 scrollbar-hide snap-x snap-mandatory">
        @foreach($popularItems as $idx => $item)
        @php
            $itemJson = $item->only(['id','name','description','price','is_featured','prep_time','rating_avg','rating_count','variants','tags']);
            $itemJson['image'] = $item->imageUrl();
        @endphp
        <button @click="openModal({{ json_encode($itemJson) }})"
                class="popular-card flex-shrink-0 w-44 rounded-2xl text-left snap-start stagger-in"
                style="animation-delay: {{ $idx * 80 }}ms">
            <div class="h-32 bg-slate-100 overflow-hidden relative">
                <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}"
                     class="w-full h-full object-cover card-img">
                <div class="absolute top-2.5 left-2.5 badge-rating text-white text-[10px] px-2.5 py-1 rounded-full font-bold flex items-center gap-1">
                    <svg class="w-3 h-3 fill-current text-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    {{ $item->formattedRating() }}
                </div>
                @if($item->is_featured)
                <div class="absolute bottom-2 right-2 badge-popular text-white text-[9px] px-2 py-0.5 rounded-full font-bold">
                    BEST
                </div>
                @endif
            </div>
            <div class="p-3.5">
                <div class="font-semibold text-slate-800 text-[13px] leading-tight mb-1.5 line-clamp-2">{{ $item->name }}</div>
                <div class="flex items-center justify-between">
                    <div class="text-orange-700 font-bold text-sm">{{ $item->formattedPrice() }}</div>
                    <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center">
                        <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                </div>
            </div>
        </button>
        @endforeach
    </div>
</div>
@endif


{{-- ══════════════════════════════════════════════
     CATEGORY TABS (sticky)
══════════════════════════════════════════════ --}}
<div class="sticky top-12 z-20 cat-bar" x-data="{activeCategory: 'semua'}">
    <div class="max-w-md mx-auto">
        <div class="flex gap-2 overflow-x-auto px-4 py-3 scrollbar-hide">
            <button @click="activeCategory = 'semua'"
                    :class="activeCategory === 'semua' ? 'cat-pill-active' : 'cat-pill-inactive'"
                    class="cat-pill flex-shrink-0 px-4 py-2 rounded-full text-sm font-semibold">
                Semua
            </button>
            @foreach($categories as $cat)
            <button @click="activeCategory = '{{ $cat->slug }}'"
                    :class="activeCategory === '{{ $cat->slug }}' ? 'cat-pill-active' : 'cat-pill-inactive'"
                    class="cat-pill flex-shrink-0 flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-semibold">
                <span>{{ $cat->icon }}</span>
                <span>{{ $cat->name }}</span>
            </button>
            @endforeach
        </div>
    </div>


{{-- ══════════════════════════════════════════════
     MENU PER KATEGORI
══════════════════════════════════════════════ --}}
<div class="max-w-md mx-auto px-4 pt-6 space-y-10 pb-4">

    @foreach($categories as $cat)
    <div x-show="activeCategory === 'semua' || activeCategory === '{{ $cat->slug }}'"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         id="cat-{{ $cat->slug }}">

        {{-- Judul Kategori --}}
        <div class="flex items-center gap-3 mb-5">
            <div class="cat-header-icon">
                {{ $cat->icon }}
            </div>
            <div>
                <h2 class="font-display font-bold text-slate-800 text-lg">{{ $cat->name }}</h2>
                <p class="text-[11px] text-slate-400 font-medium">{{ $cat->availableItems->count() }} pilihan tersedia</p>
            </div>
        </div>

        {{-- Grid item --}}
        @if($cat->availableItems->count() > 0)
        <div class="grid grid-cols-2 gap-3.5">
            @foreach($cat->availableItems as $idx => $item)
            @php
                $itemJson = $item->only(['id','name','description','price','is_featured','prep_time','rating_avg','rating_count','variants','tags']);
                $itemJson['image'] = $item->imageUrl();
            @endphp
            <button @click="openModal({{ json_encode($itemJson) }})"
                    class="menu-card group rounded-2xl text-left">

                {{-- Gambar --}}
                <div class="relative h-36 bg-slate-100 overflow-hidden rounded-t-2xl">
                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}"
                         class="w-full h-full object-cover menu-img">

                    {{-- Gradient overlay bottom --}}
                    <div class="absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-black/20 to-transparent pointer-events-none"></div>

                    @if($item->is_featured)
                    <div class="absolute top-2.5 left-2.5 badge-popular text-white text-[10px] px-2.5 py-0.5 rounded-full font-bold flex items-center gap-1">
                        ★ Populer
                    </div>
                    @endif

                    @if($item->isOutOfStock())
                    <div class="absolute inset-0 oos-overlay flex items-center justify-center">
                        <span class="bg-white/90 text-slate-700 text-xs font-bold px-4 py-1.5 rounded-full shadow-sm">Habis</span>
                    </div>
                    @endif

                    {{-- Prep time badge --}}
                    <div class="absolute bottom-2 right-2 bg-black/40 backdrop-blur-sm text-white text-[9px] px-2 py-0.5 rounded-full font-medium flex items-center gap-1">
                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $item->prep_time }}m
                    </div>
                </div>

                {{-- Info --}}
                <div class="p-3.5">
                    <h3 class="font-semibold text-slate-800 text-[13px] leading-snug mb-1.5 line-clamp-2 group-hover:text-orange-800 transition-colors">{{ $item->name }}</h3>

                    {{-- Rating --}}
                    <div class="flex items-center gap-1 text-[11px] text-slate-400 mb-2.5">
                        <svg class="w-3.5 h-3.5 text-amber-400 fill-current" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <span class="font-medium">{{ $item->formattedRating() }}</span>
                    </div>

                    {{-- Harga & tombol + --}}
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-orange-700 text-sm">{{ $item->formattedPrice() }}</span>
                        @if(!$item->isOutOfStock())
                        <div class="menu-add-btn w-7 h-7 text-white rounded-full flex items-center justify-center text-sm font-bold">
                            +
                        </div>
                        @endif
                    </div>
                </div>
            </button>
            @endforeach
        </div>
        @else
        <div class="text-center py-10">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-3 text-2xl">🍃</div>
            <p class="text-slate-400 text-sm">Belum ada menu tersedia di kategori ini.</p>
        </div>
        @endif
    </div>
    @endforeach
</div>
</div>

{{-- Spacer bawah --}}
<div class="h-8"></div>

@endsection
