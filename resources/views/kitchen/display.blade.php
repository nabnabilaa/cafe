@extends('layouts.admin')
@section('title', 'Kitchen Display System')

@section('admin-content')
<div class="bg-gray-900 -m-6 p-6 min-h-[calc(100vh-80px)] rounded-2xl">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-white">🍳 Kitchen Display System</h2>
        <div class="flex gap-4 items-center">
            <span class="flex items-center gap-2 text-sm text-gray-400">
                <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
                Auto-sync Active
            </span>
            <div class="bg-gray-800 px-4 py-2 rounded-lg font-mono text-gray-300">
                {{ now()->format('H:i') }}
            </div>
        </div>
    </div>

    @livewire('kitchen-display')
</div>
@endsection
