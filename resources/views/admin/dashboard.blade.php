@extends('layouts.admin')
@section('title', 'Dashboard')

@section('admin-content')

<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['label'=>'Pendapatan Hari Ini', 'value'=>'Rp '.number_format($stats['revenue_today'], 0, ',', '.'), 'sub'=>$stats['orders_today'].' pesanan', 'icon'=>'💰', 'color'=>'amber'],
        ['label'=>'Meja Terisi', 'value'=>$stats['tables_occupied'].'/'.$stats['tables_total'], 'sub'=>$stats['tables_available'].' tersedia', 'icon'=>'🪑', 'color'=>'blue'],
        ['label'=>'Antrian Dapur', 'value'=>$stats['kitchen_queue'], 'sub'=>'item menunggu', 'icon'=>'👨‍🍳', 'color'=>'orange'],
        ['label'=>'Pendapatan Bulan Ini', 'value'=>'Rp '.number_format($stats['revenue_month'], 0, ',', '.'), 'sub'=>$stats['orders_month'].' pesanan', 'icon'=>'📈', 'color'=>'green'],
    ] as $card)
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-5">
        <div class="flex items-start justify-between mb-3">
            <div class="text-2xl">{{ $card['icon'] }}</div>
        </div>
        <div class="font-bold text-2xl text-stone-800 mb-0.5">{{ $card['value'] }}</div>
        <div class="text-xs text-stone-400">{{ $card['label'] }}</div>
        <div class="text-xs text-stone-500 mt-1">{{ $card['sub'] }}</div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 xl:grid-cols-5 gap-6">
    <div class="xl:col-span-3">
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-5">
            <h2 class="font-semibold text-stone-800 mb-4">🗺️ Peta Meja</h2>
            @livewire('table-map')
        </div>
    </div>

    <div class="xl:col-span-2">
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-5 h-full">
            <h2 class="font-semibold text-stone-800 mb-4">📋 Order Masuk</h2>
            @livewire('order-monitor')
        </div>
    </div>
</div>

<div class="mt-6 bg-white rounded-2xl border border-stone-100 shadow-sm p-5">
    <h2 class="font-semibold text-stone-800 mb-4">📊 Pendapatan 7 Hari Terakhir</h2>
    <div class="relative h-48">
        <canvas id="revenueChart"></canvas>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('revenueChart');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($chartData['labels']),
        datasets: [{
            label: 'Pendapatan',
            data: @json($chartData['values']),
            borderColor: '#92400e',
            backgroundColor: 'rgba(146, 64, 14, 0.08)',
            borderWidth: 2.5,
            pointBackgroundColor: '#92400e',
            pointRadius: 4,
            tension: 0.4,
            fill: true,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { grid: { color: '#f5f5f4' }, ticks: { callback: v => 'Rp ' + Number(v).toLocaleString('id-ID'), font: { size: 11 } } },
            x: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});
</script>
@endpush
@endsection
