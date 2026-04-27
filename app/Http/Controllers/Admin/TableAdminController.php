<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TableAdminController extends Controller
{
    public function index()
    {
        $tables = Table::orderBy('number')->get();
        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'number' => 'required|string|unique:tables',
            'capacity' => 'required|integer|min:1',
            'location' => 'nullable|string',
        ]);

        $table = Table::create([
            'number' => $request->number,
            'capacity' => $request->capacity,
            'location' => $request->location,
            'status' => 'available',
            'qr_code' => $request->number . '-' . \Illuminate\Support\Str::random(5),
        ]);

        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil ditambahkan.');
    }

    public function edit(Table $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, Table $table)
    {
        $request->validate([
            'number' => 'required|string|unique:tables,number,' . $table->id,
            'capacity' => 'required|integer|min:1',
            'location' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $table->update([
            'number' => $request->number,
            'capacity' => $request->capacity,
            'location' => $request->location,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil diperbarui.');
    }

    public function destroy(Table $table)
    {
        $table->delete();
        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil dihapus.');
    }
}
