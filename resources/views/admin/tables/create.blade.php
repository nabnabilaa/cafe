@extends('layouts.admin')

@section('title', 'Tambah Meja')

@section('admin-content')
<div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6 max-w-lg">
    <form action="{{ route('admin.tables.store') }}" method="POST">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Nomor / Nama Meja</label>
                <input type="text" name="number" placeholder="Contoh: 01, VIP-1" class="w-full border border-stone-200 rounded-lg px-3 py-2 focus:border-amber-500 focus:outline-none" required>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Kapasitas (Orang)</label>
                    <input type="number" name="capacity" min="1" value="2" class="w-full border border-stone-200 rounded-lg px-3 py-2 focus:border-amber-500 focus:outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Lokasi</label>
                    <select name="location" class="w-full border border-stone-200 rounded-lg px-3 py-2 focus:border-amber-500 focus:outline-none">
                        <option value="">(Tidak ada)</option>
                        <option value="Indoor">Indoor</option>
                        <option value="Outdoor">Outdoor</option>
                        <option value="VIP">VIP</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-3">
            <a href="{{ route('admin.tables.index') }}" class="px-4 py-2 text-sm font-medium text-stone-600 hover:text-stone-900 bg-stone-50 rounded-lg border border-stone-200">Batal</a>
            <button type="submit" class="px-4 py-2 text-sm font-bold text-white bg-amber-800 hover:bg-amber-900 rounded-lg shadow-sm">Simpan Meja</button>
        </div>
    </form>
</div>
@endsection
