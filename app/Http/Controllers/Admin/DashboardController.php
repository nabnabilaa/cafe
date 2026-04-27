<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Table;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'revenue_today'    => Order::whereDate('created_at', today())
                                       ->whereIn('status', ['paid','processing','ready','delivered'])
                                       ->sum('total'),
            'orders_today'     => Order::whereDate('created_at', today())
                                       ->whereIn('status', ['paid','processing','ready','delivered'])
                                       ->count(),
            'revenue_month'    => Order::whereMonth('created_at', now()->month)
                                       ->whereIn('status', ['paid','processing','ready','delivered'])
                                       ->sum('total'),
            'orders_month'     => Order::whereMonth('created_at', now()->month)
                                       ->whereIn('status', ['paid','processing','ready','delivered'])
                                       ->count(),
            'tables_total'     => Table::where('is_active', true)->count(),
            'tables_occupied'  => Table::where('status', 'occupied')->count(),
            'tables_available' => Table::where('status', 'available')->count(),
            'kitchen_queue'    => Order::whereIn('kitchen_status', ['queued','processing'])->count(),
        ];

        // Data chart 7 hari terakhir
        $chartData = [
            'labels' => [],
            'values' => [],
        ];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartData['labels'][] = $date->format('d M');
            $chartData['values'][] = Order::whereDate('created_at', $date)
                                          ->whereIn('status', ['paid','processing','ready','delivered'])
                                          ->sum('total');
        }

        return view('admin.dashboard', compact('stats', 'chartData'));
    }
}
