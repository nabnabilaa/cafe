@extends('layouts.admin')

@section('title', 'Tambah Menu Baru')

@section('admin-content')
<div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6 max-w-2xl">
    <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Nama Menu</label>
                <input type="text" name="name" class="w-full border border-stone-200 rounded-lg px-3 py-2 focus:border-amber-500 focus:outline-none" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Kategori</label>
                <select name="menu_category_id" class="w-full border border-stone-200 rounded-lg px-3 py-2 focus:border-amber-500 focus:outline-none" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="price" min="0" class="w-full border border-stone-200 rounded-lg px-3 py-2 focus:border-amber-500 focus:outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Upload Gambar</label>
                    <input type="file" name="image_file" accept="image/*" class="w-full text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Stok</label>
                    <input type="number" name="stock" min="0" placeholder="Kosongkan jika unlimited" class="w-full border border-stone-200 rounded-lg px-3 py-2 focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Waktu Siap (Menit)</label>
                    <input type="number" name="prep_time" min="1" value="10" class="w-full border border-stone-200 rounded-lg px-3 py-2 focus:border-amber-500 focus:outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Kalori</label>
                    <input type="number" name="calories" min="0" placeholder="Opsional" class="w-full border border-stone-200 rounded-lg px-3 py-2 focus:border-amber-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Tags</label>
                <input type="text" name="tags" placeholder="Misal: pedas, best-seller, promo" class="w-full border border-stone-200 rounded-lg px-3 py-2 focus:border-amber-500 focus:outline-none">
                <p class="text-xs text-stone-500 mt-1">Pisahkan dengan koma (,).</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full border border-stone-200 rounded-lg px-3 py-2 focus:border-amber-500 focus:outline-none"></textarea>
            </div>

            <div class="flex gap-6 pt-2">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_available" value="1" checked class="w-4 h-4 text-amber-600 focus:ring-amber-500 border-stone-300 rounded">
                    <span class="text-sm text-stone-700">Tersedia (Bisa Dipesan)</span>
                </label>
                
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 text-amber-600 focus:ring-amber-500 border-stone-300 rounded">
                    <span class="text-sm text-stone-700">Tandai Populer (Bintang)</span>
                </label>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-3">
            <a href="{{ route('admin.menus.index') }}" class="px-4 py-2 text-sm font-medium text-stone-600 hover:text-stone-900 bg-stone-50 rounded-lg border border-stone-200">Batal</a>
            <button type="submit" class="px-4 py-2 text-sm font-bold text-white bg-amber-800 hover:bg-amber-900 rounded-lg shadow-sm">Simpan Menu</button>
        </div>
    </form>
</div>
@endsection
