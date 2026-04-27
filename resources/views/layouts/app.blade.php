<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, viewport-fit=cover">
    <meta name="theme-color" content="#1a0f0a">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Kopi Nusantara — pesan menu favoritmu langsung dari meja. Cepat, hangat, tanpa antri.">
    <title>@yield('title', config('app.name', 'Kopi Nusantara'))</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>☕</text></svg>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,700;1,9..144,600;1,9..144,700&family=Geist:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            /* Tema Modern Slate & Vibrant Orange */
            --espresso: #1e293b;       /* Slate 800 - Tombol utama */
            --espresso-2: #334155;     /* Slate 700 - Hover tombol */
            --cream: #f8fafc;          /* Slate 50 - Background utama */
            --cream-2: #f1f5f9;        /* Slate 100 - Background sekunder */
            --milk: #ffffff;           /* Putih murni - Card background */
            --crema: #ea580c;          /* Orange 600 - Aksen harga/utama */
            --crema-2: #f97316;        /* Orange 500 - Highlight sekunder */
            --terracotta: #dc2626;     /* Merah - Aksen error/penting */
            --leaf: #16a34a;           /* Hijau - Sukses/Aktif */
            --ink: #0f172a;            /* Slate 900 - Teks utama gelap */
            --ink-2: #475569;          /* Slate 600 - Teks sekunder */
            --ink-3: #94a3b8;          /* Slate 400 - Teks tersier/muted */
            --line: #e2e8f0;           /* Slate 200 - Garis border */
        }
        html, body { background: var(--cream); color: var(--ink); }
        body { font-family: 'Geist', ui-sans-serif, system-ui, sans-serif; -webkit-font-smoothing: antialiased; }
        .font-display { font-family: 'Fraunces', serif; font-optical-sizing: auto; letter-spacing: -0.01em; }
        .font-display-italic { font-family: 'Fraunces', serif; font-style: italic; font-optical-sizing: auto; }
        [x-cloak] { display: none !important; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

        /* Subtle grain texture overlay for warmth */
        .grain::before {
            content: '';
            position: fixed; inset: 0; pointer-events: none; z-index: 1;
            opacity: 0.035; mix-blend-mode: multiply;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }
        /* Card hover/tap feedback */
        .tap { transition: transform .15s ease, box-shadow .2s ease; }
        .tap:active { transform: scale(.97); }

        /* Custom scrollbar for chips/horizontal lists */
        .chip { transition: all .2s ease; }
        .chip:active { transform: scale(.94); }

        /* Underline animation on category title */
        .deco-underline { position: relative; display: inline-block; }
        .deco-underline::after {
            content: ''; position: absolute; left: 0; right: 25%; bottom: -4px;
            height: 6px; background: var(--crema-2); border-radius: 99px; opacity: .4;
        }

        /* Selected pill */
        .pill-active { background: var(--espresso); color: var(--milk); border-color: var(--espresso); }

        /* iOS safe area for bottom nav */
        .pb-safe { padding-bottom: calc(env(safe-area-inset-bottom, 0px) + 0.5rem); }
        .bottom-nav-h { height: calc(56px + env(safe-area-inset-bottom, 0px)); }

        @keyframes slideUp { from { transform: translateY(8px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .animate-slide-up { animation: slideUp .3s ease-out both; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen grain" x-data="cafeApp()" x-init="initApp()">

{{-- ════════════════════════════════════════
     TOP HEADER (compact) — sticky
═════════════════════════════════════════ --}}
<header class="sticky top-0 z-40 bg-[color:var(--cream)]/85 backdrop-blur-lg border-b border-[color:var(--line)]/60">
    <div class="max-w-md mx-auto px-4 h-12 flex items-center justify-between">
        <a href="{{ route('menu.index') }}" class="flex items-center gap-2" data-testid="header-logo">
            <span class="font-display text-[15px] font-bold tracking-tight text-[color:var(--ink)]">Kopi</span>
            <span class="font-display-italic text-[15px] font-semibold text-[color:var(--crema)]">Nusantara</span>
        </a>

        <div class="flex items-center gap-1.5">
            @if(isset($table) && $table)
            <span class="inline-flex items-center gap-1 bg-[color:var(--milk)] border border-[color:var(--line)] rounded-full px-2 py-0.5 text-[10px] font-semibold text-[color:var(--ink-2)]" data-testid="header-table-badge">
                <span class="w-1.5 h-1.5 rounded-full bg-[color:var(--leaf)] animate-pulse"></span>
                Meja {{ $table->number }}
            </span>
            @endif

            <a href="{{ route('cart.index') }}"
               class="relative w-9 h-9 rounded-full bg-[color:var(--espresso)] text-[color:var(--milk)] flex items-center justify-center tap"
               data-testid="header-cart-button">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span x-show="cartCount" x-text="getCartBadge()"
                      class="absolute -top-1 -right-1 bg-[color:var(--crema-2)] text-white text-[10px] min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center font-bold border-2 border-[color:var(--cream)]"></span>
            </a>
        </div>
    </div>
</header>

{{-- ════════════════════════════════════════
     FLASH (server-side success)
═════════════════════════════════════════ --}}
@if(session('success'))
    <div x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false, 3000)"
         x-transition.duration.300ms
         class="fixed top-14 left-1/2 -translate-x-1/2 z-50 bg-[color:var(--leaf)] text-white px-4 py-2 rounded-full text-xs shadow-lg font-medium flex items-center gap-2"
         data-testid="flash-success">
        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
        </svg>
        {{ session('success') }}
    </div>
@endif

<main class="relative z-10 pb-24">
    @yield('content')
</main>

{{-- ════════════════════════════════════════
     ITEM DETAIL — bottom sheet modal
═════════════════════════════════════════ --}}
<div x-show="modalOpen" x-cloak
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click.self="closeModal()"
     class="fixed inset-0 z-50 bg-black/65 flex items-end justify-center"
     style="display:none"
     data-testid="item-modal">

    <div x-show="modalOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="translate-y-full"
         x-transition:enter-end="translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="translate-y-0"
         x-transition:leave-end="translate-y-full"
         class="w-full max-w-md bg-[color:var(--milk)] rounded-t-[24px] overflow-hidden max-h-[92vh] overflow-y-auto"
         @click.stop>

        {{-- Drag handle --}}
        <div class="flex justify-center pt-2.5 pb-1">
            <div class="w-10 h-1 rounded-full bg-[color:var(--line)]"></div>
        </div>

        {{-- Image --}}
        <div class="relative h-44 bg-[color:var(--cream-2)] mx-3 rounded-2xl overflow-hidden">
            <img :src="modalItem.image" :alt="modalItem.name" class="w-full h-full object-cover">
            <button @click="closeModal()" data-testid="modal-close-button"
                    class="absolute top-2.5 right-2.5 bg-black/50 backdrop-blur-sm text-white w-7 h-7 rounded-full flex items-center justify-center">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <button @click="toggleFavorite(modalItem.id)" data-testid="modal-favorite-button"
                    class="absolute top-2.5 left-2.5 bg-black/50 backdrop-blur-sm text-white w-7 h-7 rounded-full flex items-center justify-center">
                <svg class="w-3.5 h-3.5" :class="isFavorite(modalItem.id) ? 'text-rose-400 fill-current' : ''"
                     fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </button>
            <div x-show="modalItem.is_featured"
                 class="absolute bottom-2.5 left-2.5 bg-[color:var(--crema-2)] text-[color:var(--espresso)] text-[10px] px-2 py-0.5 rounded-full font-bold">
                ★ Best Seller
            </div>
        </div>

        {{-- Body --}}
        <div class="p-4">
            <div class="flex items-start justify-between gap-3 mb-1">
                <h2 class="font-display text-lg font-bold text-[color:var(--ink)] leading-tight" x-text="modalItem.name" data-testid="modal-item-name"></h2>
                <span class="font-display text-base font-bold text-[color:var(--crema)] whitespace-nowrap" x-text="formatRupiah(modalItem.price)"></span>
            </div>

            <div class="flex items-center gap-2.5 text-[11px] text-[color:var(--ink-3)] mb-2.5">
                <span class="flex items-center gap-1">
                    <svg class="w-3 h-3 text-[color:var(--crema-2)] fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <span x-text="modalItem.rating_avg"></span>
                    <span x-text="'(' + modalItem.rating_count + ')'"></span>
                </span>
                <span>•</span>
                <span class="flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span x-text="'~' + modalItem.prep_time + ' min'"></span>
                </span>
                <template x-if="modalItem.tags && modalItem.tags.length">
                    <div class="flex gap-1 ml-auto">
                        <template x-for="t in modalItem.tags.slice(0,2)" :key="t">
                            <span class="bg-[color:var(--cream-2)] text-[color:var(--ink-2)] px-1.5 py-0.5 rounded-full text-[9px] font-medium uppercase tracking-wider" x-text="t"></span>
                        </template>
                    </div>
                </template>
            </div>

            <p class="text-[color:var(--ink-2)] text-[13px] leading-relaxed mb-4" x-text="modalItem.description"></p>

            <template x-if="modalItem.variants && modalItem.variants.length > 0">
                <div class="mb-4 space-y-3">
                    <template x-for="variant in modalItem.variants" :key="variant.name">
                        <div>
                            <div class="text-[12px] font-semibold text-[color:var(--ink-2)] mb-1.5 uppercase tracking-wider" x-text="variant.name"></div>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="opt in variant.options" :key="opt">
                                    <button @click="selectVariant(variant.name, opt)"
                                            :class="selectedVariants[variant.name] === opt
                                                ? 'pill-active'
                                                : 'bg-white border-[color:var(--line)] text-[color:var(--ink-2)]'"
                                            class="chip px-3 py-1 rounded-full border text-[12px] font-medium">
                                        <span x-text="opt"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            <div class="mb-4">
                <label class="text-[12px] font-semibold text-[color:var(--ink-2)] block mb-1.5 uppercase tracking-wider">Catatan</label>
                <textarea x-model="itemNote" placeholder="cth: tanpa es, gula sedikit"
                          rows="2" data-testid="modal-note-input"
                          class="w-full bg-white border border-[color:var(--line)] rounded-xl px-3 py-2 text-[13px] text-[color:var(--ink)] resize-none focus:outline-none focus:ring-2 focus:ring-[color:var(--crema-2)] focus:border-transparent placeholder:text-[color:var(--ink-3)]"></textarea>
            </div>

            <div class="flex items-center gap-3">
                <div class="flex items-center gap-1 bg-[color:var(--cream-2)] rounded-full px-1 py-1">
                    <button @click="modalQty = Math.max(1, modalQty - 1)" data-testid="modal-qty-minus"
                            class="w-7 h-7 rounded-full bg-white text-[color:var(--ink)] flex items-center justify-center font-bold text-base">−</button>
                    <span class="font-bold text-[color:var(--ink)] w-5 text-center text-sm" x-text="modalQty" data-testid="modal-qty-value"></span>
                    <button @click="modalQty++" data-testid="modal-qty-plus"
                            class="w-7 h-7 rounded-full bg-white text-[color:var(--ink)] flex items-center justify-center font-bold text-base">+</button>
                </div>

                <button @click="addToCart()" :disabled="addingToCart" data-testid="modal-add-to-cart"
                        class="flex-1 bg-[color:var(--espresso)] text-[color:var(--milk)] py-2.5 rounded-full font-semibold text-sm tap disabled:opacity-70 flex items-center justify-center gap-2">
                    <span x-show="!addingToCart">+ Keranjang</span>
                    <span x-show="addingToCart">Menambah...</span>
                    <span x-show="!addingToCart" class="opacity-80" x-text="formatRupiah(modalItem.price * modalQty)"></span>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════
     BOTTOM NAVIGATION (mobile native)
═════════════════════════════════════════ --}}
@php $navRoute = request()->route()?->getName(); @endphp
<nav class="fixed bottom-0 inset-x-0 z-40 bg-[color:var(--milk)]/95 backdrop-blur-lg border-t border-[color:var(--line)]/70 pb-safe"
     data-testid="bottom-nav">
    <div class="max-w-md mx-auto grid grid-cols-4 px-2 pt-2">
        <a href="{{ route('menu.index') }}" data-testid="nav-menu"
           class="flex flex-col items-center gap-0.5 py-1 {{ in_array($navRoute, ['menu.index','menu.table']) ? 'text-[color:var(--espresso)]' : 'text-[color:var(--ink-3)]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7"/>
            </svg>
            <span class="text-[10px] font-semibold tracking-wide">Menu</span>
        </a>
        <a href="{{ route('favorites.index') }}" data-testid="nav-favorites"
           class="flex flex-col items-center gap-0.5 py-1 {{ $navRoute === 'favorites.index' ? 'text-[color:var(--espresso)]' : 'text-[color:var(--ink-3)]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
            <span class="text-[10px] font-semibold tracking-wide">Favorit</span>
        </a>
        <a href="{{ route('cart.index') }}" data-testid="nav-cart"
           class="flex flex-col items-center gap-0.5 py-1 relative {{ $navRoute === 'cart.index' ? 'text-[color:var(--espresso)]' : 'text-[color:var(--ink-3)]' }}">
            <div class="relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span x-show="cartCount" x-text="getCartBadge()"
                      class="absolute -top-1.5 -right-1.5 bg-[color:var(--crema-2)] text-white text-[9px] min-w-[15px] h-[15px] px-1 rounded-full flex items-center justify-center font-bold"></span>
            </div>
            <span class="text-[10px] font-semibold tracking-wide">Keranjang</span>
        </a>
        <a href="{{ route('orders.history') }}" data-testid="nav-orders"
           class="flex flex-col items-center gap-0.5 py-1 {{ $navRoute === 'orders.history' ? 'text-[color:var(--espresso)]' : 'text-[color:var(--ink-3)]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 3v5a1 1 0 001 1h5"/>
            </svg>
            <span class="text-[10px] font-semibold tracking-wide">Pesanan</span>
        </a>
    </div>
</nav>

<script>
function cafeApp() {
    return {
        cartCount: 0,
        getCartBadge() { return this.cartCount > 9 ? '9+' : this.cartCount; },
        favorites: [],
        modalOpen: false,
        modalItem: {},
        modalQty: 1,
        selectedVariants: {},
        itemNote: '',
        addingToCart: false,

        initApp() {
            this.refreshCartCount();
            try { this.favorites = JSON.parse(localStorage.getItem('kn_favorites') || '[]'); } catch(e) { this.favorites = []; }
        },

        async refreshCartCount() {
            try {
                const r = await fetch('/cart/count');
                const d = await r.json();
                this.cartCount = d.count;
            } catch(e) {}
        },

        // ───── Favorites (localStorage) ─────
        isFavorite(id) { return this.favorites.includes(Number(id)); },
        toggleFavorite(id) {
            id = Number(id);
            if (this.isFavorite(id)) this.favorites = this.favorites.filter(x => x !== id);
            else this.favorites = [...this.favorites, id];
            localStorage.setItem('kn_favorites', JSON.stringify(this.favorites));
        },

        // ───── Modal ─────
        openModal(item) {
            this.modalItem = item;
            this.modalQty = 1;
            this.itemNote = '';
            this.selectedVariants = {};
            if (item.variants && item.variants.length) {
                item.variants.forEach(v => {
                    if (v.options.length > 0) this.selectedVariants[v.name] = v.options[0];
                });
            }
            this.modalOpen = true;
            document.body.style.overflow = 'hidden';
        },
        closeModal() {
            this.modalOpen = false;
            document.body.style.overflow = '';
        },
        selectVariant(name, opt) { this.selectedVariants[name] = opt; },

        async addToCart(itemOverride = null, qtyOverride = null, customOverride = null) {
            const item = itemOverride || this.modalItem;
            const qty  = qtyOverride  || this.modalQty;
            this.addingToCart = true;
            const custom = customOverride || { ...this.selectedVariants };
            if (!customOverride && this.itemNote) custom['Catatan'] = this.itemNote;

            try {
                const r = await fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        item_id: item.id,
                        qty: qty,
                        customization: Object.keys(custom).length ? custom : null,
                    }),
                });
                const d = await r.json();
                if (d.success) {
                    this.cartCount = d.cart_count;
                    if (!itemOverride) this.closeModal();
                    this.showToast(d.message);
                }
            } finally {
                this.addingToCart = false;
            }
        },

        async quickAdd(item) {
            // For items without variants, instant 1-tap add
            if (item.variants && item.variants.length > 0) {
                this.openModal(item);
                return;
            }
            await this.addToCart(item, 1, {});
        },

        showToast(msg) {
            const el = document.createElement('div');
            el.className = 'fixed top-14 left-1/2 -translate-x-1/2 z-[60] bg-[color:var(--espresso)] text-[color:var(--milk)] px-4 py-2 rounded-full text-xs shadow-lg font-medium flex items-center gap-2';
            el.setAttribute('data-testid', 'toast');
            el.innerHTML = `<svg class="w-3.5 h-3.5 text-[color:var(--crema-2)]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>${msg}`;
            document.body.appendChild(el);
            setTimeout(() => el.style.opacity = '0', 2400);
            setTimeout(() => el.remove(), 2700);
        },

        formatRupiah(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); },
    }
}

// Save order ID for history (called from order-status page)
window.saveOrderToHistory = function(orderId) {
    try {
        const list = JSON.parse(localStorage.getItem('kn_orders') || '[]');
        if (!list.includes(orderId)) {
            list.unshift(orderId);
            localStorage.setItem('kn_orders', JSON.stringify(list.slice(0, 20)));
        }
    } catch(e) {}
};
</script>
@stack('scripts')
</body>
</html>
