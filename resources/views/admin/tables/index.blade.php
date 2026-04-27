@extends('layouts.admin')

@section('title', 'Manage Tables & QR Codes')

@section('admin-content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-lg font-medium">All Tables</h2>
        <a href="{{ route('admin.tables.create') }}" class="bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-slate-800 transition-colors">
            + Add Table
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500">
                <tr>
                    <th class="px-6 py-4 font-medium">Table Number</th>
                    <th class="px-6 py-4 font-medium">Capacity</th>
                    <th class="px-6 py-4 font-medium">Lokasi</th>
                    <th class="px-6 py-4 font-medium">Status</th>
                    <th class="px-6 py-4 font-medium">QR Code</th>
                    <th class="px-6 py-4 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($tables as $table)
                <tr class="hover:bg-slate-50/50">
                    <td class="px-6 py-4 font-medium text-slate-900">{{ $table->number }}</td>
                    <td class="px-6 py-4">{{ $table->capacity }} pax</td>
                    <td class="px-6 py-4 text-stone-500">{{ $table->location ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            {{ $table->status === 'available' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-800' }}">
                            {{ ucfirst($table->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 bg-white p-1 border border-slate-200 rounded">
                                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(54)->generate(url('/?table=' . $table->qr_code)) !!}
                            </div>
                            <div class="text-xs text-slate-500 font-mono">
                                {{ $table->qr_code }}
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right flex items-center justify-end gap-2">
                        <a href="{{ route('admin.tables.edit', $table) }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-xs bg-indigo-50 px-2 py-1 rounded">Edit</a>
                        <form action="{{ route('admin.tables.destroy', $table) }}" method="POST" onsubmit="return confirm('Hapus meja ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:text-rose-900 font-medium text-xs bg-rose-50 px-2 py-1 rounded">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-slate-500">No tables configured.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
