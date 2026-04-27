@extends('layouts.app')

@section('title', 'Favorit — Kopi Nusantara')

@section('content')
<div class="max-w-md mx-auto" x-data="favoritesPage()">
    <div class="px-4 pt-5 pb-4">
        <div class="flex items-center gap-3 mb-1">
            <a href="{{ route('menu.index') }}" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 hover:bg-slate-200 transition">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="font-display text-xl font-bold text-slate-800">Menu Favorit</h1>
        </div>
        <p class="text-sm text-slate-400 ml-11"><span x-text="favorites.length"></span> item tersimpan</p>
    </div>

    {{-- Empty State --}}
    <div x-show="favorites.length === 0" class="flex flex-col items-center justify-center py-20 px-4" x-cloak>
        <div class="text-6xl mb-4">❤️</div>
        <h2 class="font-display text-lg font-bold text-slate-700 mb-2">Belum ada favorit</h2>
        <p class="text-slate-400 text-sm text-center mb-6">Tandai menu kesukaanmu agar mudah dipesan kembali!</p>
        <a href="{{ route('menu.index') }}" class="bg-orange-600 text-white px-6 py-2.5 rounded-full font-semibold hover:bg-orange-500 transition">Cari Menu</a>
    </div>

    {{-- Daftar Favorit --}}
    <div x-show="favorites.length > 0" class="px-4 space-y-3 mb-4" x-cloak>
        <template x-for="item in favoriteItems" :key="item.id">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-3 flex gap-3 relative">
                <img :src="item.image" :alt="item.name" class="w-20 h-20 rounded-xl object-cover flex-shrink-0 bg-slate-100">
                <div class="flex-1 min-w-0 flex flex-col justify-center">
                    <h3 class="font-semibold text-slate-800 text-sm leading-snug mb-1" x-text="item.name"></h3>
                    <div class="font-bold text-orange-600 text-sm mb-2" x-text="'Rp ' + Number(item.price).toLocaleString('id-ID')"></div>
                    <div class="flex items-center gap-2">
                        <button @click="openModal(item)" class="bg-slate-900 text-white text-xs px-3 py-1.5 rounded-full font-medium">Lihat</button>
                        <button @click="toggleFavorite(item.id); loadFavorites()" class="w-7 h-7 flex items-center justify-center rounded-full bg-slate-100 text-slate-400">
                            <svg class="w-3.5 h-3.5 text-rose-500 fill-current" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>

<script>
    // Data semua item dari server
    const allItems = @json($items);

    function favoritesPage() {
        return {
            favorites: [],
            favoriteItems: [],
            init() {
                this.loadFavorites();
            },
            loadFavorites() {
                try {
                    this.favorites = JSON.parse(localStorage.getItem('kn_favorites') || '[]');
                } catch(e) { this.favorites = []; }
                
                // Filter items from server data
                this.favoriteItems = allItems.filter(item => this.favorites.includes(item.id));
            }
        }
    }
</script>
@endsection
