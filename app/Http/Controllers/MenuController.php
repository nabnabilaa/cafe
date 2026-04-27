<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Table;
use App\Models\TableSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class MenuController extends Controller
{
    /**
     * Entry point saat pelanggan scan QR meja.
     */
    public function tableEntry(Table $table)
    {
        abort_if(! $table->is_active, 404, 'Meja tidak tersedia.');

        $token = request()->cookie('table_session_token');
        $session = null;

        if ($token) {
            $session = TableSession::where('token', $token)
                                   ->where('table_id', $table->id)
                                   ->whereNull('closed_at')
                                   ->first();
        }

        if (! $session) {
            $session = TableSession::create([
                'table_id' => $table->id,
                'pax'      => 1,
            ]);
            $table->update(['status' => 'occupied']);
            Cookie::queue('table_session_token', $session->token, 480);
        }

        return redirect()->route('menu.table', $table)
                         ->withCookie(Cookie::make('table_session_token', $session->token, 480));
    }

    /**
     * Halaman menu utama — dengan atau tanpa meja.
     */
    public function index(Request $request, Table $table = null)
    {
        $categories = MenuCategory::where('is_active', true)
                                   ->with(['availableItems' => function ($q) {
                                       $q->orderByDesc('is_featured')
                                         ->orderByDesc('order_count');
                                   }])
                                   ->orderBy('sort_order')
                                   ->get();

        $popularItems = MenuItem::available()
                                ->where('is_featured', true)
                                ->orderByDesc('order_count')
                                ->limit(8)
                                ->get();

        $session = null;
        if ($table) {
            $token   = $request->cookie('table_session_token');
            $session = TableSession::where('token', $token)
                                   ->where('table_id', $table->id)
                                   ->whereNull('closed_at')
                                   ->first();
        }

        return view('customer.menu', compact('categories', 'popularItems', 'table', 'session'));
    }

    /**
     * Detail satu item menu.
     */
    public function show(MenuItem $item)
    {
        abort_if(! $item->is_available, 404);
        $item->load('category');

        $related = MenuItem::available()
                           ->where('menu_category_id', $item->menu_category_id)
                           ->where('id', '!=', $item->id)
                           ->limit(4)
                           ->get();

        return view('customer.item-detail', compact('item', 'related'));
    }
}
