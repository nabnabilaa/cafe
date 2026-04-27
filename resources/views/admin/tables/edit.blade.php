@extends('layouts.admin')

@section('title', 'Edit Meja: ' . $table->number)

@section('admin-content')
<div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6 max-w-lg">
    <form action="{{ route('admin.tables.update', $table) }}" method="POST">
        @csrf @method('PUT')
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Nomor / Nama Meja</label>
                <input type="text" name="number" value="{{ $table->number }}" class="w-full border border-stone-200 rounded-lg px-3 py-2 focus:border-amber-500 focus:outline-none" required>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Kapasitas (Orang)</label>
                    <input type="number" name="capacity" min="1" value="{{ $table->capacity }}" class="w-full border border-stone-200 rounded-lg px-3 py-2 focus:border-amber-500 focus:outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Lokasi</label>
                    <select name="location" class="w-full border border-stone-200 rounded-lg px-3 py-2 focus:border-amber-500 focus:outline-none">
                        <option value="" {{ empty($table->location) ? 'selected' : '' }}>(Tidak ada)</option>
                        <option value="Indoor" {{ $table->location === 'Indoor' ? 'selected' : '' }}>Indoor</option>
                        <option value="Outdoor" {{ $table->location === 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
                        <option value="VIP" {{ $table->location === 'VIP' ? 'selected' : '' }}>VIP</option>
                    </select>
                </div>
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" {{ $table->is_active ? 'checked' : '' }} class="w-4 h-4 text-amber-600 focus:ring-amber-500 border-stone-300 rounded">
                    <span class="text-sm text-stone-700">Meja Aktif (Bisa Dipilih)</span>
                </label>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-3">
            <a href="{{ route('admin.tables.index') }}" class="px-4 py-2 text-sm font-medium text-stone-600 hover:text-stone-900 bg-stone-50 rounded-lg border border-stone-200">Batal</a>
            <button type="submit" class="px-4 py-2 text-sm font-bold text-white bg-amber-800 hover:bg-amber-900 rounded-lg shadow-sm">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
